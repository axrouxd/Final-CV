import axios from 'axios';
import { router } from '@inertiajs/react';

// Configurar axios para usar CSRF token de Laravel
axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
axios.defaults.headers.common['Accept'] = 'application/json';

// Obtener CSRF token del meta tag
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
if (csrfToken) {
    axios.defaults.headers.common['X-CSRF-TOKEN'] = csrfToken;
}

// Interceptor para manejar errores de autenticación
axios.interceptors.response.use(
    (response) => response,
    (error) => {
        if (error.response?.status === 401) {
            router.visit('/login');
        }
        return Promise.reject(error);
    }
);

export const api = axios.create({
    baseURL: '/api',
    headers: {
        'Content-Type': 'application/json',
    },
    withCredentials: true, // Necesario para enviar cookies de sesión con Sanctum
});

// Tipos
export interface Document {
    id: number;
    user_id: number;
    title: string;
    original_filename: string;
    stored_filename: string;
    file_path: string;
    mime_type: string;
    file_size: number;
    document_type: string | null;
    description: string | null;
    metadata: Record<string, any> | null;
    is_processed: boolean;
    created_at: string;
    updated_at: string;
    analyses?: DocumentAnalysis[];
}

export interface DocumentAnalysis {
    id: number;
    document_id: number;
    analysis_type: string;
    extracted_text: string[] | null;
    document_category: string | null;
    classification_confidence: number | null;
    extracted_fields: Record<string, any> | null;
    metadata: Record<string, any> | null;
    processing_status: string;
    error_message: string | null;
    created_at: string;
    updated_at: string;
}

export interface Resume {
    id: number;
    user_id: number | null;
    candidate_name: string;
    candidate_email: string;
    candidate_phone: string | null;
    original_filename: string;
    stored_filename: string;
    file_path: string;
    mime_type: string;
    file_size: number;
    extracted_data: Record<string, any> | null;
    skills: string[] | null;
    experience: any[] | null;
    education: any[] | null;
    summary: string | null;
    ml_score: number | null;
    is_processed: boolean;
    is_selected: boolean;
    created_at: string;
    updated_at: string;
    analyses?: ResumeAnalysis[];
}

export interface ResumeAnalysis {
    id: number;
    resume_id: number;
    job_posting_id: number | null;
    overall_score: number;
    skills_match_score: number | null;
    experience_score: number | null;
    education_score: number | null;
    skill_matches: string[] | null;
    missing_skills: string[] | null;
    strengths: string[] | null;
    weaknesses: string[] | null;
    recommendation: string | null;
    processing_status: string;
    error_message: string | null;
    created_at: string;
    updated_at: string;
    job_posting?: JobPosting;
    resume?: Resume;
}

export interface JobPosting {
    id: number;
    user_id: number;
    title: string;
    description: string;
    department: string | null;
    location: string | null;
    employment_type: string | null;
    required_skills: string[];
    preferred_skills: string[] | null;
    min_experience_years: number | null;
    education_level: string | null;
    salary_min: number | null;
    salary_max: number | null;
    is_active: boolean;
    closing_date: string | null;
    created_at: string;
    updated_at: string;
    resume_analyses?: ResumeAnalysis[];
}

// API Functions
export const documentsApi = {
    list: (params?: Record<string, any>) => 
        api.get<{ data: Document[]; current_page: number; last_page: number; total: number }>('/documents', { params }),
    
    get: (id: number) => 
        api.get<Document>(`/documents/${id}`),
    
    create: (data: FormData) => 
        api.post<Document>('/documents', data, {
            headers: { 'Content-Type': 'multipart/form-data' },
        }),
    
    delete: (id: number) => 
        api.delete(`/documents/${id}`),
    
    download: (id: number) => 
        window.open(`/api/documents/${id}/download`, '_blank'),
};

export const resumesApi = {
    list: (params?: Record<string, any>) => 
        api.get<{ data: Resume[]; current_page: number; last_page: number; total: number }>('/resumes', { params }),
    
    get: (id: number) => 
        api.get<Resume>(`/resumes/${id}`),
    
    create: (data: FormData) => 
        api.post<Resume>('/resumes', data, {
            headers: { 'Content-Type': 'multipart/form-data' },
        }),
    
    analyze: (id: number, jobPostingId: number) => 
        api.post(`/resumes/${id}/analyze`, { job_posting_id: jobPostingId }),
    
    toggleSelection: (id: number) => 
        api.post<Resume>(`/resumes/${id}/toggle-selection`),
    
    delete: (id: number) => 
        api.delete(`/resumes/${id}`),
    
    download: (id: number) => 
        window.open(`/api/resumes/${id}/download`, '_blank'),
};

export const jobPostingsApi = {
    list: (params?: Record<string, any>) => 
        api.get<{ data: JobPosting[]; current_page: number; last_page: number; total: number }>('/job-postings', { params }),
    
    get: (id: number) => 
        api.get<JobPosting>(`/job-postings/${id}`),
    
    create: (data: Partial<JobPosting>) => 
        api.post<JobPosting>('/job-postings', data),
    
    update: (id: number, data: Partial<JobPosting>) => 
        api.put<JobPosting>(`/job-postings/${id}`, data),
    
    delete: (id: number) => 
        api.delete(`/job-postings/${id}`),
    
    topCandidates: (id: number) => 
        api.get<ResumeAnalysis[]>(`/job-postings/${id}/top-candidates`),
};

