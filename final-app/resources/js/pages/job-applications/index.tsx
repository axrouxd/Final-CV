import AppLayout from '@/layouts/app-layout';
import { Head, Link } from '@inertiajs/react';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Briefcase, Clock, CheckCircle2, XCircle, Eye } from 'lucide-react';
import applications from '@/routes/applications';

interface JobApplication {
    id: number;
    status: string;
    cover_letter: string | null;
    created_at: string;
    reviewed_at: string | null;
    job_posting: {
        id: number;
        title: string;
        department: string | null;
        location: string | null;
    };
    resume: {
        id: number;
        candidate_name: string;
        original_filename: string;
    } | null;
}

interface Props {
    applications: {
        data: JobApplication[];
        current_page: number;
        last_page: number;
        total: number;
    };
}

const getStatusBadge = (status: string) => {
    const statusConfig = {
        pendiente: { label: 'Pendiente', variant: 'default' as const, icon: Clock },
        en_revision: { label: 'En Revisión', variant: 'default' as const, icon: Eye },
        entrevista: { label: 'Entrevista', variant: 'default' as const, icon: Briefcase },
        aceptada: { label: 'Aceptada', variant: 'default' as const, icon: CheckCircle2 },
        rechazada: { label: 'Rechazada', variant: 'outline' as const, icon: XCircle },
    };

    const config = statusConfig[status as keyof typeof statusConfig] || statusConfig.pendiente;
    const Icon = config.icon;

    return (
        <Badge variant={config.variant} className="flex items-center gap-1">
            <Icon className="h-3 w-3" />
            {config.label}
        </Badge>
    );
};

export default function ApplicationsIndex({ applications }: Props) {
    return (
        <AppLayout>
            <Head title="Mis Solicitudes de Empleo" />
            
            <div className="container mx-auto py-6 space-y-6">
                <div>
                    <h1 className="text-3xl font-bold">Mis Solicitudes de Empleo</h1>
                    <p className="text-muted-foreground">
                        Aquí puedes ver el estado de todas tus solicitudes
                    </p>
                </div>

                {applications.data.length === 0 ? (
                    <Card>
                        <CardContent className="py-12 text-center">
                            <Briefcase className="h-12 w-12 mx-auto text-muted-foreground mb-4" />
                            <h3 className="text-lg font-semibold mb-2">No tienes solicitudes aún</h3>
                            <p className="text-muted-foreground mb-4">
                                Aplica a ofertas sugeridas desde tu dashboard
                            </p>
                            <Link href="/dashboard">
                                <Button>Ver Ofertas Sugeridas</Button>
                            </Link>
                        </CardContent>
                    </Card>
                ) : (
                    <div className="space-y-4">
                        {applications.data.map((application) => (
                            <Card key={application.id}>
                                <CardHeader>
                                    <div className="flex justify-between items-start">
                                        <div className="flex-1">
                                            <CardTitle className="text-lg">
                                                {application.job_posting.title}
                                            </CardTitle>
                                            <CardDescription className="mt-1">
                                                {application.job_posting.department && (
                                                    <span>{application.job_posting.department} • </span>
                                                )}
                                                {application.job_posting.location || 'Remoto'}
                                            </CardDescription>
                                        </div>
                                        {getStatusBadge(application.status)}
                                    </div>
                                </CardHeader>
                                <CardContent>
                                    <div className="space-y-3">
                                        <div className="flex justify-between text-sm">
                                            <span className="text-muted-foreground">CV utilizado:</span>
                                            <span>{application.resume?.original_filename || 'N/A'}</span>
                                        </div>
                                        <div className="flex justify-between text-sm">
                                            <span className="text-muted-foreground">Fecha de solicitud:</span>
                                            <span>{new Date(application.created_at).toLocaleDateString('es-PE')}</span>
                                        </div>
                                        {application.reviewed_at && (
                                            <div className="flex justify-between text-sm">
                                                <span className="text-muted-foreground">Fecha de revisión:</span>
                                                <span>{new Date(application.reviewed_at).toLocaleDateString('es-PE')}</span>
                                            </div>
                                        )}
                                        <div className="flex justify-end pt-2">
                                            <Link href={applications?.show?.url ? applications.show.url(application.id) : `/applications/${application.id}`}>
                                                <Button variant="outline" size="sm">
                                                    Ver Detalles
                                                </Button>
                                            </Link>
                                        </div>
                                    </div>
                                </CardContent>
                            </Card>
                        ))}
                    </div>
                )}
            </div>
        </AppLayout>
    );
}

