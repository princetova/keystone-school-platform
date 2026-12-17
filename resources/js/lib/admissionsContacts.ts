export const admissionsEmail = 'keystonebritish@gmail.com';
export const admissionsLines = [
    {
        label: 'WhatsApp Line 1',
        display: '08032200728',
        number: '2348032200728',
    },
    {
        label: 'WhatsApp Line 2',
        display: '07072055517',
        number: '2347072055517',
    },
];

export function admissionsWhatsApp(number: string, reference?: string): string {
    const message = reference
        ? `Hello Keystone British Schools, I have submitted admission enquiry ${reference}. Please could you help me with the next steps?`
        : 'Hello Keystone British Schools, I would like to make an admission enquiry. Please advise me on the next steps.';
    return `https://wa.me/${number}?text=${encodeURIComponent(message)}`;
}

export const enquiryStatuses = [
    { value: 'new', label: 'New' },
    { value: 'contacted', label: 'Contacted' },
    { value: 'follow_up_required', label: 'Follow-up required' },
    { value: 'resolved', label: 'Resolved' },
];
export function enquiryStatus(value: string): string {
    return (
        enquiryStatuses.find((status) => status.value === value)?.label ?? value
    );
}
export function enquiryDate(value: string): string {
    return new Intl.DateTimeFormat('en-NG', {
        dateStyle: 'medium',
        timeStyle: 'short',
        timeZone: 'Africa/Lagos',
    }).format(new Date(value));
}
