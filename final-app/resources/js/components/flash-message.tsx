import { useEffect, useState } from 'react';
import { Alert, AlertDescription, AlertTitle } from '@/components/ui/alert';
import { CheckCircle2, XCircle, X } from 'lucide-react';

interface FlashMessageProps {
    success?: string | null;
    error?: string | null;
    onDismiss?: () => void;
}

export default function FlashMessage({ success, error, onDismiss }: FlashMessageProps) {
    const [isVisible, setIsVisible] = useState(!!(success || error));

    useEffect(() => {
        setIsVisible(!!(success || error));
        if (success || error) {
            const timer = setTimeout(() => {
                setIsVisible(false);
                onDismiss?.();
            }, 5000); // Auto-dismiss after 5 seconds

            return () => clearTimeout(timer);
        }
    }, [success, error, onDismiss]);

    if (!isVisible || (!success && !error)) {
        return null;
    }

    return (
        <div className="fixed top-4 right-4 z-50 max-w-md w-full">
            <Alert variant={success ? 'default' : 'destructive'} className="shadow-lg">
                <div className="flex items-start gap-3">
                    {success ? (
                        <CheckCircle2 className="h-5 w-5 text-green-600 mt-0.5" />
                    ) : (
                        <XCircle className="h-5 w-5 mt-0.5" />
                    )}
                    <div className="flex-1">
                        <AlertTitle>{success ? 'Éxito' : 'Error'}</AlertTitle>
                        <AlertDescription>{success || error}</AlertDescription>
                    </div>
                    <button
                        onClick={() => {
                            setIsVisible(false);
                            onDismiss?.();
                        }}
                        className="text-muted-foreground hover:text-foreground"
                    >
                        <X className="h-4 w-4" />
                    </button>
                </div>
            </Alert>
        </div>
    );
}

