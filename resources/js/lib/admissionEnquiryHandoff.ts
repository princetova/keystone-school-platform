type HandoffStorage = Pick<Storage, 'getItem' | 'setItem'>;

export function claimAdmissionWhatsAppHandoff(
    reference: string,
    autoOpen: boolean,
    storage: HandoffStorage,
): boolean {
    if (!autoOpen) return false;
    try {
        const key = `keystone:admission-whatsapp:${reference}`;
        if (storage.getItem(key)) return false;
        storage.setItem(key, 'opened');
        return true;
    } catch {
        return false;
    }
}
