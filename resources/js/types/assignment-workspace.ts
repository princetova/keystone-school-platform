export type AssignmentState = 'draft' | 'published';
export type SubmissionStatus =
    | 'not_submitted'
    | 'draft'
    | 'submitted'
    | 'under_review'
    | 'reviewed'
    | 'overdue';

export interface AssignmentListItem {
    id: number;
    title: string;
    subject: string;
    grade: string;
    session: string;
    term: string;
    due_at: string;
    published_at: string | null;
    state?: AssignmentState;
    status?: SubmissionStatus;
    eligible_count?: number;
    submission_count?: number;
}

export interface StoredFile {
    id: number;
    name: string;
    size_bytes: number;
    download_url: string;
}
