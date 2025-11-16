import { router } from '@inertiajs/react';
import { jobPostingsApi, type JobPosting } from '@/lib/api';

export function useJobPostings() {
    const createJobPosting = (data: Partial<JobPosting>, onSuccess?: () => void) => {
        jobPostingsApi.create(data)
            .then(() => {
                router.reload({ only: ['jobPostings'] });
                onSuccess?.();
            })
            .catch((error) => {
                console.error('Error al crear oferta:', error);
            });
    };

    return { createJobPosting };
}

