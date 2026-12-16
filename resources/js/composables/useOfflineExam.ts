export type OfflineQuestion = {
    index: number;
    question_type: 'objective' | 'theory';
    number_label: string;
    prompt: string;
    options: Array<{ option_key: string; content: string }>;
};

export type OfflineAnswer = {
    objective_option_key: string | null;
    theory_text: string | null;
    handwriting_strokes: unknown[];
    client_sequence: number;
    server_saved_at: string | null;
};

type StoredAnswer = OfflineAnswer & {
    answerKey: string;
    attemptId: number;
    questionIndex: number;
    syncState: 'saved_locally' | 'synchronized' | 'conflict';
};

export type OfflinePackage = {
    attempt_id: number;
    approved_version_id: number;
    deadline_at: string;
    server_now: string;
    questions: OfflineQuestion[];
};

type StoredAttempt = OfflinePackage & {
    attemptKey: string;
    preparedAt: string;
    submissionIntentId: string | null;
};

type StoredOperation = {
    operationId: string;
    attemptId: number;
    questionIndex: number;
    approvedVersionId: number;
    clientSequence: number;
    objectiveOptionKey: string | null;
    theoryText: string | null;
    handwritingStrokes: unknown[];
    state: 'pending' | 'acknowledged' | 'stale' | 'rejected';
};

type SyncResult = {
    operation_id: string;
    question_index?: number;
    state: 'acknowledged' | 'stale' | 'rejected';
    reason?: string | null;
    server_saved_at?: string | null;
    server_client_sequence?: number;
};

const DB_NAME = 'keystone-offline-cbt';
const DB_VERSION = 1;
const DOC_CACHE = 'keystone-cbt-documents-v1';

const operationId = (): string => {
    if (typeof crypto !== 'undefined' && 'randomUUID' in crypto) {
        return crypto.randomUUID();
    }
    return `${Date.now()}-${Math.random().toString(16).slice(2)}`;
};

const xsrfToken = (): string => {
    const match = document.cookie.match(/(?:^|; )XSRF-TOKEN=([^;]*)/);
    return match ? decodeURIComponent(match[1]) : '';
};

let database: Promise<IDBDatabase> | null = null;
const openDatabase = (): Promise<IDBDatabase> => {
    if (database) return database;
    database = new Promise((resolve, reject) => {
        if (!('indexedDB' in window)) {
            reject(
                new Error('This browser does not provide IndexedDB storage.'),
            );
            return;
        }
        const request = window.indexedDB.open(DB_NAME, DB_VERSION);
        request.onerror = () =>
            reject(
                request.error ?? new Error('IndexedDB could not be opened.'),
            );
        request.onupgradeneeded = () => {
            const db = request.result;
            if (!db.objectStoreNames.contains('attempts'))
                db.createObjectStore('attempts', { keyPath: 'attemptKey' });
            if (!db.objectStoreNames.contains('answers'))
                db.createObjectStore('answers', { keyPath: 'answerKey' });
            if (!db.objectStoreNames.contains('operations')) {
                const store = db.createObjectStore('operations', {
                    keyPath: 'operationId',
                });
                store.createIndex('attemptId', 'attemptId', { unique: false });
            }
        };
        request.onsuccess = () => resolve(request.result);
    });
    return database;
};

const transaction = async <T>(
    stores: string[],
    mode: IDBTransactionMode,
    action: (tx: IDBTransaction) => T,
): Promise<T> => {
    const db = await openDatabase();
    const tx = db.transaction(stores, mode);
    const completed = new Promise<void>((resolve, reject) => {
        tx.oncomplete = () => resolve();
        tx.onerror = () =>
            reject(tx.error ?? new Error('IndexedDB transaction failed.'));
        tx.onabort = () =>
            reject(tx.error ?? new Error('IndexedDB transaction was aborted.'));
    });
    const value = action(tx);
    await completed;
    return value;
};

const requestValue = <T>(request: IDBRequest<T>): Promise<T> =>
    new Promise((resolve, reject) => {
        request.onsuccess = () => resolve(request.result);
        request.onerror = () =>
            reject(request.error ?? new Error('IndexedDB request failed.'));
    });

export const useOfflineExam = (attemptId: number) => {
    const key = String(attemptId);
    const prepare = async (offlinePackage: OfflinePackage): Promise<void> => {
        await openDatabase();
        if (navigator.storage?.persist) await navigator.storage.persist();
        await transaction(['attempts'], 'readwrite', (tx) => {
            tx.objectStore('attempts').put({
                ...offlinePackage,
                attemptKey: key,
                preparedAt: new Date().toISOString(),
                submissionIntentId: null,
            } satisfies StoredAttempt);
        });
        try {
            const registration = await navigator.serviceWorker.ready;
            registration.active?.postMessage({
                type: 'CACHE_ATTEMPT_DOCUMENT',
                url: window.location.href,
            });
        } catch {
            // The IndexedDB package remains usable if service workers are unavailable.
        }
    };

    const loadAnswers = async (): Promise<Record<string, OfflineAnswer>> => {
        const db = await openDatabase();
        const tx = db.transaction('answers', 'readonly');
        const all = await requestValue<StoredAnswer[]>(
            tx.objectStore('answers').getAll(),
        );
        return Object.fromEntries(
            all
                .filter((item) => item.attemptId === attemptId)
                .map((item) => [String(item.questionIndex), item]),
        );
    };

    const saveAnswer = async (
        questionIndex: number,
        answer: OfflineAnswer,
    ): Promise<string> => {
        const opId = operationId();
        // IndexedDB cannot clone Vue proxies, including nested stroke arrays.
        // Capture one detached answer revision before awaiting the transaction.
        const snapshot = JSON.parse(
            JSON.stringify({
                objective_option_key: answer.objective_option_key,
                theory_text: answer.theory_text,
                handwriting_strokes: answer.handwriting_strokes,
                client_sequence: answer.client_sequence,
                server_saved_at: answer.server_saved_at,
            }),
        ) as OfflineAnswer;
        await transaction(['answers', 'operations'], 'readwrite', (tx) => {
            tx.objectStore('answers').put({
                ...snapshot,
                answerKey: `${key}:${questionIndex}`,
                attemptId,
                questionIndex,
                syncState: 'saved_locally',
            } satisfies StoredAnswer);
            tx.objectStore('operations').put({
                operationId: opId,
                attemptId,
                questionIndex,
                approvedVersionId: 0,
                clientSequence: snapshot.client_sequence,
                objectiveOptionKey: snapshot.objective_option_key,
                theoryText: snapshot.theory_text,
                handwritingStrokes: snapshot.handwriting_strokes,
                state: 'pending',
            } satisfies StoredOperation);
        });
        return opId;
    };

    const setApprovedVersion = async (
        approvedVersionId: number,
    ): Promise<void> => {
        const db = await openDatabase();
        const readTx = db.transaction('operations', 'readonly');
        const operations = await requestValue<StoredOperation[]>(
            readTx
                .objectStore('operations')
                .index('attemptId')
                .getAll(attemptId),
        );
        await transaction(['operations'], 'readwrite', (tx) => {
            operations.forEach((item) => {
                item.approvedVersionId = approvedVersionId;
                tx.objectStore('operations').put(item);
            });
        });
    };

    const pendingOperations = async (): Promise<StoredOperation[]> => {
        const db = await openDatabase();
        const tx = db.transaction('operations', 'readonly');
        const all = await requestValue<StoredOperation[]>(
            tx.objectStore('operations').index('attemptId').getAll(attemptId),
        );
        return all.filter((item) => item.state === 'pending');
    };

    const markResults = async (results: SyncResult[]): Promise<void> => {
        const db = await openDatabase();
        const readTx = db.transaction(['answers', 'operations'], 'readonly');
        const [operations, answers] = await Promise.all([
            requestValue<StoredOperation[]>(
                readTx.objectStore('operations').getAll(),
            ),
            requestValue<StoredAnswer[]>(
                readTx.objectStore('answers').getAll(),
            ),
        ]);
        const operationsById = new Map(
            operations.map((item) => [item.operationId, item]),
        );
        const answersByKey = new Map(
            answers.map((item) => [item.answerKey, item]),
        );
        await transaction(['answers', 'operations'], 'readwrite', (tx) => {
            for (const result of results) {
                const op = operationsById.get(result.operation_id);
                if (!op) continue;
                const answer = answersByKey.get(`${key}:${op.questionIndex}`);
                if (result.state === 'acknowledged') {
                    const newerPending = operations.some(
                        (candidate) =>
                            candidate.attemptId === attemptId &&
                            candidate.questionIndex === op.questionIndex &&
                            candidate.state === 'pending' &&
                            candidate.clientSequence > op.clientSequence,
                    );
                    if (answer) {
                        if (!newerPending) answer.syncState = 'synchronized';
                        answer.server_saved_at =
                            result.server_saved_at ?? answer.server_saved_at;
                        tx.objectStore('answers').put(answer);
                    }
                    tx.objectStore('operations').delete(op.operationId);
                    continue;
                }
                op.state = result.state;
                tx.objectStore('operations').put(op);
                if (answer) {
                    answer.syncState = 'conflict';
                    tx.objectStore('answers').put(answer);
                }
            }
        });
    };

    const synchronize = async (
        approvedVersionId: number,
        submissionIntentId: string | null = null,
    ): Promise<{
        results: SyncResult[];
        submission: {
            state: string;
            receipt_code?: string | null;
            reason?: string;
        } | null;
    }> => {
        const allPending = await pendingOperations();
        const operations = allPending.slice(0, 50);
        const canSubmit = allPending.length === operations.length;
        const response = await fetch(
            `/student/examinations/attempts/${attemptId}/offline/synchronize`,
            {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                    'X-XSRF-TOKEN': xsrfToken(),
                },
                body: JSON.stringify({
                    operations: operations.map((item) => ({
                        operation_id: item.operationId,
                        approved_version_id: approvedVersionId,
                        question_index: item.questionIndex,
                        client_sequence: item.clientSequence,
                        objective_option_key: item.objectiveOptionKey,
                        theory_text: item.theoryText,
                        handwriting_strokes: item.handwritingStrokes,
                    })),
                    submission_intent:
                        submissionIntentId && canSubmit
                            ? { intent_id: submissionIntentId }
                            : null,
                }),
            },
        );
        const payload = (await response.json().catch(() => ({}))) as {
            operations?: SyncResult[];
            submission?: {
                state: string;
                receipt_code?: string | null;
                reason?: string;
            } | null;
            message?: string;
        };
        if (!response.ok)
            throw new Error(
                payload.message ??
                    'The server could not synchronize this examination.',
            );
        const results = payload.operations ?? [];
        await markResults(results);
        if (payload.submission?.state === 'confirmed') await clear();
        return { results, submission: payload.submission ?? null };
    };

    const createSubmissionIntent = async (): Promise<string> => {
        const intent = operationId();
        const db = await openDatabase();
        const readTx = db.transaction('attempts', 'readonly');
        const attempt = await requestValue<StoredAttempt | undefined>(
            readTx.objectStore('attempts').get(key),
        );
        if (attempt)
            await transaction(['attempts'], 'readwrite', (tx) => {
                attempt.submissionIntentId = intent;
                tx.objectStore('attempts').put(attempt);
            });
        return intent;
    };

    const getSubmissionIntent = async (): Promise<string | null> => {
        const db = await openDatabase();
        const tx = db.transaction('attempts', 'readonly');
        const attempt = await requestValue<StoredAttempt | undefined>(
            tx.objectStore('attempts').get(key),
        );
        return attempt?.submissionIntentId ?? null;
    };

    const clear = async (): Promise<void> => {
        const db = await openDatabase();
        const readTx = db.transaction(['answers', 'operations'], 'readonly');
        const [answers, operations] = await Promise.all([
            requestValue<StoredAnswer[]>(
                readTx.objectStore('answers').getAll(),
            ),
            requestValue<StoredOperation[]>(
                readTx
                    .objectStore('operations')
                    .index('attemptId')
                    .getAll(attemptId),
            ),
        ]);
        await transaction(
            ['attempts', 'answers', 'operations'],
            'readwrite',
            (tx) => {
                tx.objectStore('attempts').delete(key);
                answers
                    .filter((item) => item.attemptId === attemptId)
                    .forEach((item) =>
                        tx.objectStore('answers').delete(item.answerKey),
                    );
                operations.forEach((item) =>
                    tx.objectStore('operations').delete(item.operationId),
                );
            },
        );
        await caches
            .open(DOC_CACHE)
            .then((cache) => cache.delete(window.location.href))
            .catch(() => false);
    };

    return {
        prepare,
        loadAnswers,
        saveAnswer,
        setApprovedVersion,
        pendingOperations,
        synchronize,
        createSubmissionIntent,
        getSubmissionIntent,
        clear,
    };
};
