import { useEffect, useState } from 'react';
import { Alert, AlertDescription, AlertTitle } from '@/components/ui/alert';
import { CheckCircle2, XCircle, X, Bell, Briefcase, User, Mail } from 'lucide-react';
import { usePage } from '@inertiajs/react';

interface Notification {
    id: string;
    type: string;
    title: string;
    message: string;
    variant: 'default' | 'destructive';
    icon?: React.ReactNode;
    timestamp: Date;
}

interface WebSocketNotificationsProps {
    userId?: number;
    empresaId?: number;
    userRole?: string;
}

export default function WebSocketNotifications({ 
    userId, 
    empresaId, 
    userRole 
}: WebSocketNotificationsProps) {
    const [notifications, setNotifications] = useState<Notification[]>([]);
    const { auth } = usePage().props as { auth: { user: { id: number; role: string; empresa_id?: number } } };
    
    const actualUserId = userId || auth?.user?.id;
    const actualEmpresaId = empresaId || auth?.user?.empresa_id;
    const actualRole = userRole || auth?.user?.role;

    useEffect(() => {
        if (!window.Echo) {
            console.warn('Laravel Echo no está configurado');
            return;
        }

        const channels: { unsubscribe: () => void }[] = [];

        // Suscribirse a canal privado del usuario (candidatos)
        if (actualUserId) {
            const userChannel = window.Echo.private(`user.${actualUserId}`);
            
            // Escuchar evento cv.processed
            userChannel.listen('.cv.processed', (data: any) => {
                addNotification({
                    type: 'cv.processed',
                    title: 'CV Procesado',
                    message: data.message || 'Tu CV fue analizado exitosamente.',
                    variant: 'default',
                    icon: <CheckCircle2 className="h-4 w-4" />,
                });
            });

            // Escuchar evento candidato.contactado
            userChannel.listen('.candidato.contactado', (data: any) => {
                addNotification({
                    type: 'candidato.contactado',
                    title: '¡Empresa Interesada!',
                    message: data.mensaje || `Una empresa está interesada en tu perfil para: ${data.job_title}`,
                    variant: 'default',
                    icon: <Mail className="h-4 w-4" />,
                });
            });

            channels.push(userChannel);
        }

        // Suscribirse a canal privado de empresa (reclutadores)
        if (actualEmpresaId && actualRole === 'reclutador') {
            const empresaChannel = window.Echo.private(`empresa.${actualEmpresaId}.notificaciones`);
            
            // Escuchar evento nuevo.match
            empresaChannel.listen('.nuevo.match', (data: any) => {
                addNotification({
                    type: 'nuevo.match',
                    title: 'Nuevo Candidato',
                    message: `Nuevo candidato destacado para "${data.job_title}": ${data.candidate_name} (Score: ${data.score}%)`,
                    variant: 'default',
                    icon: <User className="h-4 w-4" />,
                });
            });

            channels.push(empresaChannel);
        }

        // Suscribirse a canal público de ofertas (todos)
        const ofertasChannel = window.Echo.channel('ofertas');
        
        ofertasChannel.listen('.oferta.cerrada', (data: any) => {
            addNotification({
                type: 'oferta.cerrada',
                title: 'Oferta Cerrada',
                message: data.message || `La oferta "${data.title}" ha sido cerrada.`,
                variant: 'default',
                icon: <Briefcase className="h-4 w-4" />,
            });
        });

        channels.push(ofertasChannel);

        // Cleanup al desmontar
        return () => {
            channels.forEach(channel => {
                try {
                    channel.unsubscribe();
                } catch (e) {
                    console.warn('Error al desuscribirse del canal', e);
                }
            });
        };
    }, [actualUserId, actualEmpresaId, actualRole]);

    const addNotification = (notification: Omit<Notification, 'id' | 'timestamp'>) => {
        const newNotification: Notification = {
            ...notification,
            id: Date.now().toString() + Math.random().toString(36).substr(2, 9),
            timestamp: new Date(),
        };

        setNotifications((prev) => [...prev, newNotification]);

        // Auto-dismiss después de 5 segundos
        setTimeout(() => {
            removeNotification(newNotification.id);
        }, 5000);
    };

    const removeNotification = (id: string) => {
        setNotifications((prev) => prev.filter((n) => n.id !== id));
    };

    if (notifications.length === 0) {
        return null;
    }

    return (
        <div className="fixed top-4 right-4 z-50 space-y-2 max-w-md w-full">
            {notifications.map((notification) => (
                <Alert
                    key={notification.id}
                    variant={notification.variant}
                    className="shadow-lg animate-in slide-in-from-top-5"
                >
                    <div className="flex items-start gap-3">
                        {notification.icon || <Bell className="h-5 w-5 mt-0.5" />}
                        <div className="flex-1">
                            <AlertTitle className="text-sm font-semibold">
                                {notification.title}
                            </AlertTitle>
                            <AlertDescription className="text-sm">
                                {notification.message}
                            </AlertDescription>
                        </div>
                        <button
                            onClick={() => removeNotification(notification.id)}
                            className="text-muted-foreground hover:text-foreground mt-0.5"
                        >
                            <X className="h-4 w-4" />
                        </button>
                    </div>
                </Alert>
            ))}
        </div>
    );
}

