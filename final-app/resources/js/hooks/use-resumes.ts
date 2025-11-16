import { router } from '@inertiajs/react';
import { resumesApi } from '@/lib/api';

export function useResumes() {
    const createResume = (data: FormData, onSuccess?: () => void) => {
        resumesApi.create(data)
            .then(() => {
                router.reload({ only: ['resumes'] });
                onSuccess?.();
            })
            .catch((error) => {
                console.error('Error al subir CV:', error);
            });
    };

    return { createResume };
}

