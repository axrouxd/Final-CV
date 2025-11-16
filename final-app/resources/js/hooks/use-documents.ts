import { router } from '@inertiajs/react';
import { documentsApi } from '@/lib/api';

export function useDocuments() {
    const createDocument = (data: FormData, onSuccess?: () => void) => {
        documentsApi.create(data)
            .then(() => {
                router.reload({ only: ['documents'] });
                onSuccess?.();
            })
            .catch((error) => {
                console.error('Error al subir documento:', error);
            });
    };

    const deleteDocument = (id: number) => {
        if (confirm('¿Estás seguro de eliminar este documento?')) {
            documentsApi.delete(id)
                .then(() => {
                    router.reload({ only: ['documents'] });
                })
                .catch((error) => {
                    console.error('Error al eliminar documento:', error);
                });
        }
    };

    return { createDocument, deleteDocument };
}

