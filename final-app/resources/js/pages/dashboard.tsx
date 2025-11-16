import AppLayout from '@/layouts/app-layout';
import { dashboard } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Head, Link, usePage } from '@inertiajs/react';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { FileText, Users, Briefcase, Star, Check, Plus, Upload, ClipboardList } from 'lucide-react';
import applications from '@/routes/applications';
import WebSocketNotifications from '@/components/websocket-notifications';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard().url,
    },
];

interface SuggestedJobPosting {
    id: number;
    title: string;
    description: string;
    location: string;
    department: string;
    employment_type: string;
    empresa: string;
    score: number;
    similarity_score: number;
    ml_score: number | null;
    matching_id: number;
    estado: string;
    is_active: boolean;
}

interface Props {
    stats?: {
        documents_count: number;
        resumes_count: number;
        job_postings_count: number;
        selected_resumes_count: number;
    };
    suggestedJobPostings?: SuggestedJobPosting[];
}

export default function Dashboard({ stats, suggestedJobPostings = [] }: Props) {
    const { auth } = usePage().props as { auth: { user: { role: string; empresa_id?: number } } };
    const userRole = auth?.user?.role;
    const isCiudadano = userRole === 'ciudadano';
    const isReclutador = userRole === 'reclutador';
    const isAdmin = userRole === 'admin' || userRole === 'operador';
    
    const statsData = stats || {
        documents_count: 0,
        resumes_count: 0,
        job_postings_count: 0,
        selected_resumes_count: 0,
    };

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Dashboard" />
            <WebSocketNotifications 
                userId={auth?.user?.id}
                empresaId={auth?.user?.empresa_id}
                userRole={auth?.user?.role}
            />
            <div className="flex-1 space-y-4 p-4 md:p-8 pt-6">
                <div>
                    <h1 className="text-3xl font-bold">Dashboard</h1>
                    <p className="text-muted-foreground">Resumen del sistema de gestión documental</p>
                </div>

                <div className="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
                    <Card>
                        <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
                            <CardTitle className="text-sm font-medium">Documentos</CardTitle>
                            <FileText className="h-4 w-4 text-muted-foreground" />
                        </CardHeader>
                        <CardContent>
                            <div className="text-2xl font-bold">{statsData.documents_count}</div>
                            <p className="text-xs text-muted-foreground">Documentos gestionados</p>
                            <Link href="/documents">
                                <Button variant="link" className="p-0 h-auto mt-2">
                                    Ver todos →
                                </Button>
                            </Link>
                        </CardContent>
                    </Card>

                    <Card>
                        <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
                            <CardTitle className="text-sm font-medium">Currículums</CardTitle>
                            <Users className="h-4 w-4 text-muted-foreground" />
                        </CardHeader>
                        <CardContent>
                            <div className="text-2xl font-bold">{statsData.resumes_count}</div>
                            <p className="text-xs text-muted-foreground">CVs procesados</p>
                            <div className="flex gap-2 mt-2">
                                {isCiudadano && (
                                    <Link href="/resumes/create">
                                        <Button variant="outline" size="sm" className="h-7 text-xs">
                                            <Upload className="h-3 w-3 mr-1" />
                                            Subir CV
                                        </Button>
                                    </Link>
                                )}
                                <Link href="/resumes">
                                    <Button variant="link" className="p-0 h-auto">
                                        Ver todos →
                                    </Button>
                                </Link>
                            </div>
                        </CardContent>
                    </Card>

                    <Card>
                        <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
                            <CardTitle className="text-sm font-medium">Ofertas</CardTitle>
                            <Briefcase className="h-4 w-4 text-muted-foreground" />
                        </CardHeader>
                        <CardContent>
                            <div className="text-2xl font-bold">{statsData.job_postings_count}</div>
                            <p className="text-xs text-muted-foreground">Ofertas activas</p>
                            <div className="flex gap-2 mt-2">
                                {isReclutador && (
                                    <Link href="/job-postings/create">
                                        <Button variant="outline" size="sm" className="h-7 text-xs">
                                            <Plus className="h-3 w-3 mr-1" />
                                            Crear
                                        </Button>
                                    </Link>
                                )}
                                {(isReclutador || isAdmin) && (
                                    <Link href="/job-postings">
                                        <Button variant="link" className="p-0 h-auto">
                                            Ver todas →
                                        </Button>
                                    </Link>
                                )}
                            </div>
                        </CardContent>
                    </Card>

                    <Card>
                        <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
                            <CardTitle className="text-sm font-medium">Seleccionados</CardTitle>
                            <Star className="h-4 w-4 text-muted-foreground" />
                        </CardHeader>
                        <CardContent>
                            <div className="text-2xl font-bold">{statsData.selected_resumes_count}</div>
                            <p className="text-xs text-muted-foreground">Candidatos seleccionados</p>
                        </CardContent>
                    </Card>
                </div>

                <div className="grid gap-4 md:grid-cols-3">
                    <Card>
                        <CardHeader>
                            <CardTitle>Accesos Rápidos</CardTitle>
                            <CardDescription>Gestión del sistema</CardDescription>
                        </CardHeader>
                        <CardContent className="space-y-2">
                            <Link href="/documents">
                                <Button variant="outline" className="w-full justify-start">
                                    <FileText className="mr-2 h-4 w-4" />
                                    Gestionar Documentos
                                </Button>
                            </Link>
                            {isCiudadano ? (
                                <Link href="/resumes/create">
                                    <Button variant="default" className="w-full justify-start">
                                        <Upload className="mr-2 h-4 w-4" />
                                        Subir CV
                                    </Button>
                                </Link>
                            ) : (
                                <Link href="/resumes">
                                    <Button variant="outline" className="w-full justify-start">
                                        <Users className="mr-2 h-4 w-4" />
                                        Gestionar CVs
                                    </Button>
                                </Link>
                            )}
                            {(isReclutador || isAdmin) && (
                                <>
                                    <Link href="/job-postings">
                                        <Button variant="outline" className="w-full justify-start">
                                            <Briefcase className="mr-2 h-4 w-4" />
                                            Ver Ofertas
                                        </Button>
                                    </Link>
                                    {isReclutador && (
                                        <Link href="/job-postings/create">
                                            <Button variant="default" className="w-full justify-start">
                                                <Plus className="mr-2 h-4 w-4" />
                                                Crear Oferta
                                            </Button>
                                        </Link>
                                    )}
                                </>
                            )}
                        </CardContent>
                    </Card>

                    {isCiudadano ? (
                        <Card className="md:col-span-2">
                            <CardHeader>
                                <div className="flex justify-between items-start">
                                    <div>
                                        <CardTitle>Ofertas Sugeridas para Ti</CardTitle>
                                        <CardDescription>
                                            Ofertas de trabajo que coinciden con tu perfil (basadas en IA)
                                        </CardDescription>
                                    </div>
                                    <Link href={applications.index.url()}>
                                        <Button variant="outline" size="sm" className="flex items-center gap-2">
                                            <ClipboardList className="h-4 w-4" />
                                            Mis Solicitudes
                                        </Button>
                                    </Link>
                                </div>
                            </CardHeader>
                            <CardContent>
                                {suggestedJobPostings.length > 0 ? (
                                    <div className="grid gap-4 md:grid-cols-2">
                                        {suggestedJobPostings.map((job) => (
                                        <Card key={job.id} className="border-l-4 border-l-primary">
                                            <CardHeader className="pb-3">
                                                <div className="flex justify-between items-start">
                                                    <div className="flex-1">
                                                        <CardTitle className="text-lg">{job.title}</CardTitle>
                                                        <CardDescription>
                                                            {job.empresa} • {job.location || 'Remoto'}
                                                        </CardDescription>
                                                    </div>
                                                    <Badge variant="default" className="ml-2">
                                                        {job.score}% Match
                                                    </Badge>
                                                </div>
                                            </CardHeader>
                                            <CardContent className="pt-0">
                                                <p className="text-sm text-muted-foreground line-clamp-2 mb-3">
                                                    {job.description}
                                                </p>
                                                <div className="flex gap-2 text-xs text-muted-foreground mb-3">
                                                    {job.department && (
                                                        <span>{job.department}</span>
                                                    )}
                                                    {job.employment_type && (
                                                        <span>• {job.employment_type}</span>
                                                    )}
                                                </div>
                                                <div className="flex gap-2 items-center">
                                                    <Button
                                                        variant="default"
                                                        size="sm"
                                                        asChild
                                                    >
                                                        <Link href={`/job-postings/${job.id}`}>
                                                            Ver Detalles
                                                        </Link>
                                                    </Button>
                                                    <div className="flex gap-1 text-xs text-muted-foreground ml-auto">
                                                        <span>Similitud: {job.similarity_score}%</span>
                                                        {job.ml_score && (
                                                            <span>• ML: {job.ml_score}%</span>
                                                        )}
                                                    </div>
                                                </div>
                                            </CardContent>
                                        </Card>
                                        ))}
                                    </div>
                                ) : (
                                    <div className="text-center py-8">
                                        <Briefcase className="h-12 w-12 text-muted-foreground mx-auto mb-4" />
                                        <p className="text-muted-foreground mb-2">
                                            No hay ofertas sugeridas aún
                                        </p>
                                        <p className="text-sm text-muted-foreground mb-4">
                                            Sube tu CV para que la IA pueda encontrar ofertas que coincidan con tu perfil
                                        </p>
                                        <Link href="/resumes/create">
                                            <Button variant="default">
                                                <Upload className="mr-2 h-4 w-4" />
                                                Subir CV
                                            </Button>
                                        </Link>
                                    </div>
                                )}
                            </CardContent>
                        </Card>
                    ) : (
                        <Card className="md:col-span-2">
                            <CardHeader>
                                <CardTitle>Sistema de Gestión Documental</CardTitle>
                                <CardDescription>Con Machine Learning</CardDescription>
                            </CardHeader>
                            <CardContent>
                                <p className="text-sm text-muted-foreground mb-4">
                                    Este sistema utiliza Machine Learning y Deep Learning para:
                                </p>
                                <ul className="space-y-2 text-sm">
                                    <li className="flex items-start">
                                        <Check className="mr-2 h-4 w-4 text-primary mt-0.5" />
                                        <span>Procesamiento automático de documentos con OCR</span>
                                    </li>
                                    <li className="flex items-start">
                                        <Check className="mr-2 h-4 w-4 text-primary mt-0.5" />
                                        <span>Extracción inteligente de información de CVs</span>
                                    </li>
                                    <li className="flex items-start">
                                        <Check className="mr-2 h-4 w-4 text-primary mt-0.5" />
                                        <span>Análisis de match entre CVs y ofertas de trabajo</span>
                                    </li>
                                    <li className="flex items-start">
                                        <Check className="mr-2 h-4 w-4 text-primary mt-0.5" />
                                        <span>Clasificación automática de documentos</span>
                                    </li>
                                </ul>
                            </CardContent>
                        </Card>
                    )}
                </div>
            </div>
        </AppLayout>
    );
}
