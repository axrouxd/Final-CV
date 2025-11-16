import AppLayout from '@/layouts/app-layout';
import { Head, Link, router, useForm } from '@inertiajs/react';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { ArrowLeft } from 'lucide-react';
import InputError from '@/components/input-error';
import { type JobPosting, type Resume } from '@/lib/api';
import applications from '@/routes/applications';
import jobPostings from '@/routes/job-postings';

interface Props {
    jobPosting: JobPosting;
    resumes: Resume[];
}

export default function CreateApplication({ jobPosting, resumes }: Props) {
    const { data, setData, post, processing, errors } = useForm({
        resume_id: '',
        cover_letter: '',
    });

    const handleSubmit = (e: React.FormEvent) => {
        e.preventDefault();
        post(applications.store.url(jobPosting.id), {
            preserveScroll: true,
        });
    };

    return (
        <AppLayout>
            <Head title="Aplicar a Oferta" />
            
            <div className="container mx-auto py-6 space-y-6">
                <div className="flex items-center gap-4">
                    <Link href={jobPostings.show.url(jobPosting.id)}>
                        <Button variant="ghost" size="sm">
                            <ArrowLeft className="h-4 w-4 mr-2" />
                            Volver
                        </Button>
                    </Link>
                    <div>
                        <h1 className="text-3xl font-bold">Aplicar a Oferta</h1>
                        <p className="text-muted-foreground">{jobPosting.title}</p>
                    </div>
                </div>

                <form onSubmit={handleSubmit} className="space-y-6">
                    <Card>
                        <CardHeader>
                            <CardTitle>Información de la Solicitud</CardTitle>
                            <CardDescription>
                                Completa los datos para aplicar a esta oferta de trabajo
                            </CardDescription>
                        </CardHeader>
                        <CardContent className="space-y-4">
                            <div>
                                <Label htmlFor="resume_id">Seleccionar CV *</Label>
                                <Select
                                    value={data.resume_id}
                                    onValueChange={(value) => setData('resume_id', value)}
                                    required
                                >
                                    <SelectTrigger id="resume_id">
                                        <SelectValue placeholder="Selecciona un CV" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        {resumes.length === 0 ? (
                                            <div className="px-2 py-1.5 text-sm text-muted-foreground">
                                                No tienes CVs procesados
                                            </div>
                                        ) : (
                                            resumes.map((resume) => (
                                                <SelectItem key={resume.id} value={resume.id.toString()}>
                                                    {resume.candidate_name} - {resume.original_filename}
                                                </SelectItem>
                                            ))
                                        )}
                                    </SelectContent>
                                </Select>
                                <InputError message={errors.resume_id} />
                                {resumes.length === 0 && (
                                    <p className="text-sm text-muted-foreground mt-1">
                                        Necesitas tener al menos un CV procesado para aplicar. 
                                        <Link href="/resumes/create" className="text-primary underline ml-1">
                                            Sube un CV
                                        </Link>
                                    </p>
                                )}
                            </div>

                            <div>
                                <Label htmlFor="cover_letter">Carta de Presentación (Opcional)</Label>
                                <textarea
                                    id="cover_letter"
                                    value={data.cover_letter}
                                    onChange={(e) => setData('cover_letter', e.target.value)}
                                    placeholder="Escribe una carta de presentación explicando por qué eres el candidato ideal para este puesto..."
                                    className="w-full min-h-[150px] px-3 py-2 border rounded-md resize-y"
                                    maxLength={2000}
                                />
                                <p className="text-xs text-muted-foreground mt-1">
                                    {data.cover_letter.length}/2000 caracteres
                                </p>
                                <InputError message={errors.cover_letter} />
                            </div>
                        </CardContent>
                    </Card>

                    <div className="flex justify-end gap-4">
                        <Link href={jobPostings.show.url(jobPosting.id)}>
                            <Button type="button" variant="outline">
                                Cancelar
                            </Button>
                        </Link>
                        <Button type="submit" disabled={processing || resumes.length === 0}>
                            {processing ? 'Enviando...' : 'Enviar Solicitud'}
                        </Button>
                    </div>
                </form>
            </div>
        </AppLayout>
    );
}

