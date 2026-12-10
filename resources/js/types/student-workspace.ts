export type AcademicAvailabilityStatus =
    | 'not_assigned'
    | 'not_available'
    | 'verified';

export interface StudentIdentity {
    first_name: string;
    last_name: string;
    full_name: string;
    registration_number: string;
    admission_section: 'junior' | 'senior';
    admission_year: number;
}

export interface AcademicContextItem {
    status: AcademicAvailabilityStatus;
    label: string | null;
}

export interface AcademicContext {
    grade: AcademicContextItem;
    session: AcademicContextItem;
}

export interface SubjectTeacher {
    id: number;
    name: string;
}

export interface StudentSubject {
    offering_id: number;
    subject_id: number;
    name: string;
    code: string | null;
    teachers: SubjectTeacher[];
}
