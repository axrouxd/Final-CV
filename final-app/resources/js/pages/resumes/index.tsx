import AppLayout from '@/layouts/app-layout';
import { Head, Link, usePage } from '@inertiajs/react';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { type Resume, type JobPosting } from '@/lib/api';
import { resumesApi } from '@/lib/api';
import { router } from '@inertiajs/react';
import { Upload, Download, Eye } from 'lucide-react';

interface Props {
    resumes: { data: Resume[]; current_page: number; last_page: number; total: number };
    jobPostings: JobPosting[];
}

export default function ResumesIndex({ resumes, jobPostings }: Props) {
    const { auth } = usePage().props as { auth?: { user: { role: string } } };
    const isCiudadano = auth?.user?.role === 'ciudadano';

    const handleAnalyze = (resumeId: number, jobPostingId: string) => {
        if (!jobPostingId) return;
        
        resumesApi.analyze(resumeId, parseInt(jobPostingId))
            .then(() => {
                router.reload({ only: ['resumes'] });
            })
            .catch((error) => {
                console.error('Error al analizar CV:', error);
            });
    };

    const handleToggleSelection = (resumeId: number) => {
        resumesApi.toggleSelection(resumeId)
            .then(() => {
                router.reload({ only: ['resumes'] });
            })
            .catch((error) => {
                console.error('Error al cambiar selección:', error);
            });
    };

    return (
        <AppLayout>
            <Head title="Currículums" />
            
            <div className="container mx-auto py-6 space-y-6">
                <div className="flex justify-between items-center">
                    <div>
                        <h1 className="text-3xl font-bold">Gestión de Currículums</h1>
                        <p className="text-muted-foreground">
                            {isCiudadano ? 'Sube y gestiona tus CVs' : 'Visualiza y analiza CVs de candidatos'}
                        </p>
                    </div>
                    
                    {isCiudadano && (
                        <Link href="/resumes/create">
                            <Button>
                                <Upload className="mr-2 h-4 w-4" />
                                Subir CV
                            </Button>
                        </Link>
                    )}
                </div>

                <div className="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                    {resumes.data.map((resume) => (
                        <Card key={resume.id}>
                            <CardHeader>
                                <div className="flex justify-between items-start">
                                    <div className="flex-1">
                                        <CardTitle className="text-lg">{resume.candidate_name}</CardTitle>
                                        <CardDescription>{resume.candidate_email}</CardDescription>
                                    </div>
                                    <div className="flex flex-col gap-1 items-end">
                                        {resume.is_selected && (
                                            <Badge variant="default">Seleccionado</Badge>
                                        )}
                                        {resume.is_processed && resume.ml_score !== null && (
                                            <Badge variant="outline">Score: {resume.ml_score}</Badge>
                                        )}
                                    </div>
                                </div>
                            </CardHeader>
                            <CardContent>
                                <div className="space-y-2 text-sm">
                                    {resume.skills && resume.skills.length > 0 && (
                                        <div>
                                            <span className="text-muted-foreground">Habilidades: </span>
                                            <div className="flex flex-wrap gap-1 mt-1">
                                                {resume.skills.slice(0, 5).map((skill, idx) => (
                                                    <Badge key={idx} variant="secondary" className="text-xs">
                                                        {skill}
                                                    </Badge>
                                                ))}
                                                {resume.skills.length > 5 && (
                                                    <Badge variant="secondary" className="text-xs">
                                                        +{resume.skills.length - 5}
                                                    </Badge>
                                                )}
                                            </div>
                                        </div>
                                    )}
                                    {resume.summary && (
                                        <div className="pt-2 border-t">
                                            <p className="text-muted-foreground text-xs line-clamp-2">
                                                {resume.summary}
                                            </p>
                                        </div>
                                    )}
                                    <div className="flex gap-2 pt-2 flex-wrap">
                                        {jobPostings.length > 0 && (
                                            <Select onValueChange={(value) => handleAnalyze(resume.id, value)}>
                                                <SelectTrigger className="w-full">
                                                    <SelectValue placeholder="Analizar vs..." />
                                                </SelectTrigger>
                                                <SelectContent>
                                                    {jobPostings.map((job) => (
                                                        <SelectItem key={job.id} value={job.id.toString()}>
                                                            {job.title}
                                                        </SelectItem>
                                                    ))}
                                                </SelectContent>
                                            </Select>
                                        )}
                                        <Button
                                            variant="outline"
                                            size="sm"
                                            onClick={() => window.open(`/api/resumes/${resume.id}/view`, '_blank')}
                                        >
                                            <Eye className="mr-1 h-4 w-4" />
                                            Ver CV
                                        </Button>
                                        <Button
                                            variant="ghost"
                                            size="sm"
                                            onClick={() => window.open(`/api/resumes/${resume.id}/download`, '_blank')}
                                            title="Descargar CV"
                                        >
                                            <Download className="h-4 w-4" />
                                        </Button>
                                        <Button
                                            variant={resume.is_selected ? "default" : "outline"}
                                            size="sm"
                                            onClick={() => handleToggleSelection(resume.id)}
                                        >
                                            {resume.is_selected ? 'Deseleccionar' : 'Seleccionar'}
                                        </Button>
                                    </div>
                                    {resume.analyses && resume.analyses.length > 0 && (
                                        <div className="pt-2 border-t space-y-1">
                                            {resume.analyses.map((analysis) => (
                                                <div key={analysis.id} className="text-xs">
                                                    <div className="flex justify-between">
                                                        <span className="text-muted-foreground">
                                                            {analysis.job_posting?.title || 'Análisis general'}
                                                        </span>
                                                        <Badge variant="outline">
                                                            {analysis.overall_score}/100
                                                        </Badge>
                                                    </div>
                                                </div>
                                            ))}
                                        </div>
                                    )}
                                </div>
                            </CardContent>
                        </Card>
                    ))}
                </div>

                {resumes.data.length === 0 && (
                    <Card>
                        <CardContent className="py-12 text-center">
                            <p className="text-muted-foreground">No hay CVs subidos aún</p>
                        </CardContent>
                    </Card>
                )}
            </div>
        </AppLayout>
    );
}

