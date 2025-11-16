import AppLayout from '@/layouts/app-layout';
import { Head, Link } from '@inertiajs/react';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { ArrowLeft, Clock, CheckCircle2, XCircle, Eye, Briefcase, FileText, Home } from 'lucide-react';
import applications from '@/routes/applications';
import { dashboard } from '@/routes';

interface JobApplication {
    id: number;
    status: string;
    cover_letter: string | null;
    notes: string | null;
    created_at: string;
    reviewed_at: string | null;
    job_posting: {
        id: number;
        title: string;
        description: string;
        department: string | null;
        location: string | null;
        employment_type: string | null;
    };
    resume: {
        id: number;
        candidate_name: string;
        candidate_email: string;
        original_filename: string;
    } | null;
}

interface Props {
    application: JobApplication;
}

const getStatusInfo = (status: string) => {
    const statusConfig = {
        pendiente: { 
            label: 'Pendiente', 
            variant: 'default' as const, 
            icon: Clock,
            description: 'Tu solicitud está esperando revisión',
            color: 'text-blue-500'
        },
        en_revision: { 
            label: 'En Revisión', 
            variant: 'default' as const, 
            icon: Eye,
            description: 'Tu solicitud está siendo revisada',
            color: 'text-yellow-500'
        },
        entrevista: { 
            label: 'Entrevista', 
            variant: 'default' as const, 
            icon: Briefcase,
            description: '¡Felicidades! Has sido seleccionado para una entrevista',
            color: 'text-purple-500'
        },
        aceptada: { 
            label: 'Aceptada', 
            variant: 'default' as const, 
            icon: CheckCircle2,
            description: '¡Felicidades! Tu solicitud ha sido aceptada',
            color: 'text-green-500'
        },
        rechazada: { 
            label: 'Rechazada', 
            variant: 'outline' as const, 
            icon: XCircle,
            description: 'Tu solicitud no fue seleccionada para esta posición',
            color: 'text-red-500'
        },
    };

    return statusConfig[status as keyof typeof statusConfig] || statusConfig.pendiente;
};

export default function ApplicationShow({ application }: Props) {
    const statusInfo = getStatusInfo(application.status);
    const StatusIcon = statusInfo.icon;

    return (
        <AppLayout>
            <Head title={`Solicitud: ${application.job_posting.title}`} />
            
            <div className="container mx-auto py-6 space-y-6">
                <div className="flex items-center justify-between gap-4">
                    <div className="flex items-center gap-4">
                        <Link href={dashboard.url()}>
                            <Button variant="ghost" size="sm">
                                <Home className="h-4 w-4 mr-2" />
                                Dashboard
                            </Button>
                        </Link>
                        <Link href={applications.index.url()}>
                            <Button variant="ghost" size="sm">
                                Mis Solicitudes
                            </Button>
                        </Link>
                    </div>
                    <div className="flex-1 text-right">
                        <h1 className="text-3xl font-bold">Estado de Solicitud</h1>
                        <p className="text-muted-foreground">{application.job_posting.title}</p>
                    </div>
                </div>

                <div className="grid gap-6 md:grid-cols-3">
                    <Card className="md:col-span-2">
                        <CardHeader>
                            <CardTitle>Información de la Solicitud</CardTitle>
                        </CardHeader>
                        <CardContent className="space-y-4">
                            <div>
                                <h4 className="font-semibold mb-2">Oferta de Trabajo</h4>
                                <Link href={`/job-postings/${application.job_posting.id}`}>
                                    <p className="text-primary hover:underline">
                                        {application.job_posting.title}
                                    </p>
                                </Link>
                                <div className="flex gap-2 mt-2">
                                    {application.job_posting.department && (
                                        <Badge variant="outline">{application.job_posting.department}</Badge>
                                    )}
                                    {application.job_posting.location && (
                                        <Badge variant="outline">{application.job_posting.location}</Badge>
                                    )}
                                    {application.job_posting.employment_type && (
                                        <Badge variant="outline">{application.job_posting.employment_type}</Badge>
                                    )}
                                </div>
                            </div>

                            <div>
                                <h4 className="font-semibold mb-2">CV Utilizado</h4>
                                <div className="flex items-center gap-2">
                                    <FileText className="h-4 w-4 text-muted-foreground" />
                                    <span>{application.resume?.original_filename || 'N/A'}</span>
                                </div>
                                {application.resume && (
                                    <p className="text-sm text-muted-foreground mt-1">
                                        {application.resume.candidate_name} - {application.resume.candidate_email}
                                    </p>
                                )}
                            </div>

                            {application.cover_letter && (
                                <div>
                                    <h4 className="font-semibold mb-2">Carta de Presentación</h4>
                                    <p className="text-sm whitespace-pre-wrap bg-muted p-3 rounded-md">
                                        {application.cover_letter}
                                    </p>
                                </div>
                            )}

                            {application.notes && (
                                <div>
                                    <h4 className="font-semibold mb-2">Notas del Reclutador</h4>
                                    <p className="text-sm whitespace-pre-wrap bg-muted p-3 rounded-md">
                                        {application.notes}
                                    </p>
                                </div>
                            )}
                        </CardContent>
                    </Card>

                    <Card>
                        <CardHeader>
                            <CardTitle>Estado</CardTitle>
                        </CardHeader>
                        <CardContent className="space-y-4">
                            <div className="flex flex-col items-center gap-3">
                                <div className={`${statusInfo.color} flex items-center gap-2`}>
                                    <StatusIcon className="h-5 w-5" />
                                    <Badge variant={statusInfo.variant} className="text-base">
                                        {statusInfo.label}
                                    </Badge>
                                </div>
                                <p className="text-sm text-muted-foreground text-center">
                                    {statusInfo.description}
                                </p>
                            </div>

                            <div className="space-y-2 pt-4 border-t">
                                <div className="flex justify-between text-sm">
                                    <span className="text-muted-foreground">Fecha de solicitud:</span>
                                    <span>{new Date(application.created_at).toLocaleDateString('es-PE', {
                                        year: 'numeric',
                                        month: 'long',
                                        day: 'numeric',
                                        hour: '2-digit',
                                        minute: '2-digit'
                                    })}</span>
                                </div>
                                {application.reviewed_at && (
                                    <div className="flex justify-between text-sm">
                                        <span className="text-muted-foreground">Fecha de revisión:</span>
                                        <span>{new Date(application.reviewed_at).toLocaleDateString('es-PE', {
                                            year: 'numeric',
                                            month: 'long',
                                            day: 'numeric',
                                            hour: '2-digit',
                                            minute: '2-digit'
                                        })}</span>
                                    </div>
                                )}
                            </div>
                        </CardContent>
                    </Card>
                </div>
            </div>
        </AppLayout>
    );
}

