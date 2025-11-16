import AppLayout from '@/layouts/app-layout';
import { Head, Link, usePage } from '@inertiajs/react';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import { type JobPosting, type ResumeAnalysis, type Resume } from '@/lib/api';
import { resumesApi } from '@/lib/api';
import { router } from '@inertiajs/react';
import applications from '@/routes/applications';
import { Download } from 'lucide-react';

interface Props {
    jobPosting: JobPosting & { resume_analyses_count?: number };
    hasApplication?: {
        id: number;
        status: string;
    } | null;
}

export default function JobPostingShow({ jobPosting, hasApplication }: Props) {
    const { auth } = usePage().props as { auth?: { user: { id: number; role: string } } };
    const isOwner = auth?.user?.id === (jobPosting as any).user_id;
    const isReclutador = auth?.user?.role === 'reclutador';
    const isCiudadano = auth?.user?.role === 'ciudadano';
    
    const handleToggleSelection = (resumeId: number) => {
        resumesApi.toggleSelection(resumeId)
            .then(() => {
                router.reload({ only: ['jobPosting'] });
            })
            .catch((error) => {
                console.error('Error al cambiar selección:', error);
            });
    };

    const analyses = jobPosting.resume_analyses || [];

    return (
        <AppLayout>
            <Head title={jobPosting.title} />
            
            <div className="container mx-auto py-6 space-y-6">
                <div className="flex justify-between items-start">
                    <div>
                        <Link href={isCiudadano ? "/dashboard" : "/job-postings"}>
                            <Button variant="ghost" size="sm">
                                ← Volver
                            </Button>
                        </Link>
                        <h1 className="text-3xl font-bold mt-4">{jobPosting.title}</h1>
                        <div className="flex gap-2 mt-2">
                            {jobPosting.department && (
                                <Badge variant="outline">{jobPosting.department}</Badge>
                            )}
                            {jobPosting.location && (
                                <Badge variant="outline">{jobPosting.location}</Badge>
                            )}
                            {jobPosting.employment_type && (
                                <Badge variant="outline">{jobPosting.employment_type}</Badge>
                            )}
                            {jobPosting.is_active && (
                                <Badge variant="default">Activa</Badge>
                            )}
                        </div>
                    </div>
                </div>

                <div className="grid gap-6 md:grid-cols-3">
                    <Card className="md:col-span-2">
                        <CardHeader>
                            <CardTitle>Descripción</CardTitle>
                        </CardHeader>
                        <CardContent>
                            <p className="whitespace-pre-wrap">{jobPosting.description}</p>
                        </CardContent>
                    </Card>

                    <Card>
                        <CardHeader>
                            <CardTitle>Detalles</CardTitle>
                        </CardHeader>
                        <CardContent className="space-y-4">
                            {jobPosting.required_skills && jobPosting.required_skills.length > 0 && (
                                <div>
                                    <h4 className="font-semibold mb-2">Habilidades Requeridas</h4>
                                    <div className="flex flex-wrap gap-1">
                                        {jobPosting.required_skills.map((skill, idx) => (
                                            <Badge key={idx} variant="secondary">
                                                {skill}
                                            </Badge>
                                        ))}
                                    </div>
                                </div>
                            )}
                            {jobPosting.preferred_skills && jobPosting.preferred_skills.length > 0 && (
                                <div>
                                    <h4 className="font-semibold mb-2">Habilidades Preferidas</h4>
                                    <div className="flex flex-wrap gap-1">
                                        {jobPosting.preferred_skills.map((skill, idx) => (
                                            <Badge key={idx} variant="outline">
                                                {skill}
                                            </Badge>
                                        ))}
                                    </div>
                                </div>
                            )}
                            {jobPosting.min_experience_years && (
                                <div>
                                    <h4 className="font-semibold">Experiencia Mínima</h4>
                                    <p className="text-muted-foreground">{jobPosting.min_experience_years} años</p>
                                </div>
                            )}
                            {jobPosting.education_level && (
                                <div>
                                    <h4 className="font-semibold">Nivel Educativo</h4>
                                    <p className="text-muted-foreground">{jobPosting.education_level}</p>
                                </div>
                            )}
                        </CardContent>
                    </Card>
                </div>

                {isCiudadano && (
                    <div className="flex justify-between items-center mb-4">
                        {hasApplication ? (
                            <div className="flex items-center gap-4">
                                <Badge variant={hasApplication.status === 'aceptada' ? 'default' : 'outline'}>
                                    {hasApplication.status === 'pendiente' && 'Solicitud Enviada'}
                                    {hasApplication.status === 'en_revision' && 'En Revisión'}
                                    {hasApplication.status === 'entrevista' && 'Entrevista Programada'}
                                    {hasApplication.status === 'aceptada' && 'Aceptada'}
                                    {hasApplication.status === 'rechazada' && 'Rechazada'}
                                </Badge>
                                <Link href={applications.show.url(hasApplication.id)}>
                                    <Button variant="outline">
                                        Ver Estado de Solicitud
                                    </Button>
                                </Link>
                            </div>
                        ) : (
                            <Link href={applications.create.url(jobPosting.id)}>
                                <Button>
                                    Aplicar a esta Oferta
                                </Button>
                            </Link>
                        )}
                    </div>
                )}

                {isOwner && isReclutador && (
                    <div className="flex justify-between items-center mb-4">
                        <Link href={`/job-postings/${jobPosting.id}/candidatos`}>
                            <Button>
                                Ver Candidatos con Matching
                            </Button>
                        </Link>
                    </div>
                )}

                {/* Solo mostrar candidatos analizados para reclutadores, admin y operadores */}
                {!isCiudadano && (
                    <Card>
                        <CardHeader>
                            <CardTitle>Candidatos Analizados ({analyses.length})</CardTitle>
                            <CardDescription>
                                CVs analizados contra esta oferta, ordenados por score
                            </CardDescription>
                        </CardHeader>
                        <CardContent>
                            {analyses.length === 0 ? (
                                <p className="text-center text-muted-foreground py-8">
                                    No hay candidatos analizados aún
                                </p>
                            ) : (
                                <div className="space-y-4">
                                    {analyses.map((analysis: ResumeAnalysis & { resume?: Resume }) => (
                                        <Card key={analysis.id} className="border-l-4 border-l-primary">
                                            <CardHeader>
                                                <div className="flex justify-between items-start">
                                                    <div>
                                                        <CardTitle className="text-lg">
                                                            {analysis.resume?.candidate_name || 'Candidato'}
                                                        </CardTitle>
                                                        <CardDescription>
                                                            {analysis.resume?.candidate_email}
                                                        </CardDescription>
                                                    </div>
                                                    <div className="flex flex-col items-end gap-2">
                                                        <Badge variant="default" className="text-lg">
                                                            {typeof analysis.overall_score === 'number'
                                                                ? analysis.overall_score.toFixed(1)
                                                                : parseFloat(analysis.overall_score || '0').toFixed(1)}/100
                                                        </Badge>
                                                        {analysis.resume?.is_selected && (
                                                            <Badge variant="outline">Seleccionado</Badge>
                                                        )}
                                                    </div>
                                                </div>
                                            </CardHeader>
                                            <CardContent>
                                                <div className="grid md:grid-cols-3 gap-4 mb-4">
                                                    <div>
                                                        <p className="text-sm text-muted-foreground">Habilidades</p>
                                                        <p className="font-semibold">
                                                            {typeof analysis.skills_match_score === 'number' 
                                                                ? analysis.skills_match_score.toFixed(1)
                                                                : parseFloat(analysis.skills_match_score || '0').toFixed(1)}/100
                                                        </p>
                                                    </div>
                                                    <div>
                                                        <p className="text-sm text-muted-foreground">Experiencia</p>
                                                        <p className="font-semibold">
                                                            {typeof analysis.experience_score === 'number'
                                                                ? analysis.experience_score.toFixed(1)
                                                                : parseFloat(analysis.experience_score || '0').toFixed(1)}/100
                                                        </p>
                                                    </div>
                                                    <div>
                                                        <p className="text-sm text-muted-foreground">Educación</p>
                                                        <p className="font-semibold">
                                                            {typeof analysis.education_score === 'number'
                                                                ? analysis.education_score.toFixed(1)
                                                                : parseFloat(analysis.education_score || '0').toFixed(1)}/100
                                                        </p>
                                                    </div>
                                                </div>
                                                {analysis.strengths && analysis.strengths.length > 0 && (
                                                    <div className="mb-2">
                                                        <p className="text-sm font-semibold mb-1">Fortalezas:</p>
                                                        <ul className="list-disc list-inside text-sm text-muted-foreground">
                                                            {analysis.strengths.map((strength, idx) => (
                                                                <li key={idx}>{strength}</li>
                                                            ))}
                                                        </ul>
                                                    </div>
                                                )}
                                                {analysis.weaknesses && analysis.weaknesses.length > 0 && (
                                                    <div className="mb-2">
                                                        <p className="text-sm font-semibold mb-1">Áreas de mejora:</p>
                                                        <ul className="list-disc list-inside text-sm text-muted-foreground">
                                                            {analysis.weaknesses.map((weakness, idx) => (
                                                                <li key={idx}>{weakness}</li>
                                                            ))}
                                                        </ul>
                                                    </div>
                                                )}
                                                {analysis.recommendation && (
                                                    <div className="mt-4 p-3 bg-muted rounded-md">
                                                        <p className="text-sm font-semibold mb-1">Recomendación:</p>
                                                        <p className="text-sm">{analysis.recommendation}</p>
                                                    </div>
                                                )}
                                                <div className="flex gap-2 mt-4">
                                                    <Button
                                                        variant="outline"
                                                        size="sm"
                                                        onClick={() => window.open(`/api/resumes/${analysis.resume_id}/view`, '_blank')}
                                                    >
                                                        Ver CV
                                                    </Button>
                                                    <Button
                                                        variant="ghost"
                                                        size="sm"
                                                        onClick={() => window.open(`/api/resumes/${analysis.resume_id}/download`, '_blank')}
                                                        title="Descargar CV"
                                                    >
                                                        <Download className="h-4 w-4" />
                                                    </Button>
                                                    <Button
                                                        variant={analysis.resume?.is_selected ? "default" : "outline"}
                                                        size="sm"
                                                        onClick={() => analysis.resume && handleToggleSelection(analysis.resume.id)}
                                                    >
                                                        {analysis.resume?.is_selected ? 'Deseleccionar' : 'Seleccionar'}
                                                    </Button>
                                                </div>
                                            </CardContent>
                                        </Card>
                                    ))}
                                </div>
                            )}
                        </CardContent>
                    </Card>
                )}
            </div>
        </AppLayout>
    );
}

