import AppLayout from '@/layouts/app-layout';
import { Head, Link, router, usePage } from '@inertiajs/react';
import { useState } from 'react';
import FlashMessage from '@/components/flash-message';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Dialog, DialogContent, DialogDescription, DialogHeader, DialogTitle, DialogTrigger } from '@/components/ui/dialog';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { ArrowLeft, Star, Mail, Eye, X, CheckCircle2, User, Check, XCircle, Users, Download } from 'lucide-react';
import InputError from '@/components/input-error';

interface Candidato {
    id: number;
    matching_id: number;
    resume_id: number;
    candidate_name: string;
    candidate_email: string;
    candidate_phone?: string;
    foto?: string | null;
    score: number;
    similarity_score: number;
    ml_score?: number | null;
    estado: string;
    anos_experiencia: number;
    skills_coincidentes: string[];
    skills_faltantes: string[];
    skills_cv: string[];
    summary?: string;
    experiencia_laboral: any[];
    education: any[];
    created_at: string;
    contactado: boolean;
}

interface Props {
    jobPosting: {
        id: number;
        title: string;
        description: string;
        required_skills: string[];
        preferred_skills?: string[];
    };
    candidatos: Candidato[];
    pagination: {
        current_page: number;
        last_page: number;
        per_page: number;
        total: number;
    };
    filters: {
        min_score: number;
        min_experiencia?: number;
        estado?: string;
    };
}

export default function CandidatosIndex({ jobPosting, candidatos, pagination, filters }: Props) {
    const { flash, errors } = usePage().props as { 
        flash?: { success?: string; error?: string }; 
        errors?: { mensaje_personalizado?: string };
    };
    const [contactando, setContactando] = useState<number | null>(null);
    const [mensajePersonalizado, setMensajePersonalizado] = useState('');
    const [openDialog, setOpenDialog] = useState<number | null>(null);
    const [feedbackDialog, setFeedbackDialog] = useState<number | null>(null);
    const [feedbackResultado, setFeedbackResultado] = useState<'contratado' | 'rechazado' | 'entrevistado' | ''>('');
    const [feedbackComentarios, setFeedbackComentarios] = useState('');
    const [enviandoFeedback, setEnviandoFeedback] = useState(false);

    const handleContactar = (candidato: Candidato) => {
        setContactando(candidato.matching_id);
        
        router.post(`/matchings/${candidato.matching_id}/contactar`, {
            mensaje_personalizado: mensajePersonalizado || undefined,
        }, {
            onSuccess: () => {
                setOpenDialog(null);
                setMensajePersonalizado('');
                router.reload();
            },
            onError: () => {
                setContactando(null);
            },
            onFinish: () => {
                setContactando(null);
            },
        });
    };

    const handleFeedback = (candidato: Candidato) => {
        setEnviandoFeedback(true);
        
        router.post(`/matchings/${candidato.matching_id}/feedback`, {
            resultado: feedbackResultado,
            comentarios: feedbackComentarios || undefined,
        }, {
            onSuccess: () => {
                setFeedbackDialog(null);
                setFeedbackResultado('');
                setFeedbackComentarios('');
                router.reload();
            },
            onError: () => {
                setEnviandoFeedback(false);
            },
            onFinish: () => {
                setEnviandoFeedback(false);
            },
        });
    };

    const handleFiltros = (e: React.FormEvent<HTMLFormElement>) => {
        e.preventDefault();
        const formData = new FormData(e.currentTarget);
        const params = new URLSearchParams();
        
        if (formData.get('min_score')) {
            params.set('min_score', formData.get('min_score') as string);
        }
        if (formData.get('min_experiencia')) {
            params.set('min_experiencia', formData.get('min_experiencia') as string);
        }
        const estado = formData.get('estado') as string;
        if (estado && estado !== 'all') {
            params.set('estado', estado);
        }

        router.get(`/job-postings/${jobPosting.id}/candidatos?${params.toString()}`);
    };

    return (
        <AppLayout>
            <Head title={`Candidatos - ${jobPosting.title}`} />
            <FlashMessage success={flash?.success} error={flash?.error} />
            
            <div className="container mx-auto py-6 space-y-6">
                <div className="flex items-center gap-4">
                    <Link href={`/job-postings/${jobPosting.id}`}>
                        <Button variant="ghost" size="sm">
                            <ArrowLeft className="h-4 w-4 mr-2" />
                            Volver a Oferta
                        </Button>
                    </Link>
                    <div>
                        <h1 className="text-3xl font-bold">Candidatos</h1>
                        <p className="text-muted-foreground">{jobPosting.title}</p>
                    </div>
                </div>

                {/* Filtros */}
                <Card>
                    <CardHeader>
                        <CardTitle>Filtros</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <form onSubmit={handleFiltros} className="grid gap-4 md:grid-cols-4">
                            <div>
                                <Label htmlFor="min_score">Score Mínimo (%)</Label>
                                <Input
                                    id="min_score"
                                    name="min_score"
                                    type="number"
                                    min="0"
                                    max="100"
                                    defaultValue={filters.min_score}
                                    placeholder="0"
                                />
                            </div>
                            <div>
                                <Label htmlFor="min_experiencia">Años Experiencia</Label>
                                <Input
                                    id="min_experiencia"
                                    name="min_experiencia"
                                    type="number"
                                    min="0"
                                    defaultValue={filters.min_experiencia}
                                    placeholder="Mínimo"
                                />
                            </div>
                            <div>
                                <Label htmlFor="estado">Estado</Label>
                                <Select name="estado" defaultValue={filters.estado || 'all'}>
                                    <SelectTrigger>
                                        <SelectValue placeholder="Todos" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem value="all">Todos</SelectItem>
                                        <SelectItem value="pendiente">Pendiente</SelectItem>
                                        <SelectItem value="contactado">Contactado</SelectItem>
                                        <SelectItem value="revisado">Revisado</SelectItem>
                                        <SelectItem value="rechazado">Rechazado</SelectItem>
                                        <SelectItem value="aceptado">Aceptado</SelectItem>
                                    </SelectContent>
                                </Select>
                            </div>
                            <div className="flex items-end">
                                <Button type="submit" className="w-full">Aplicar Filtros</Button>
                            </div>
                        </form>
                    </CardContent>
                </Card>

                {/* Lista de candidatos */}
                <div className="space-y-4">
                    {candidatos.length === 0 ? (
                        <Card>
                            <CardContent className="py-12 text-center">
                                <p className="text-muted-foreground">No hay candidatos que coincidan con los filtros</p>
                            </CardContent>
                        </Card>
                    ) : (
                        candidatos.map((candidato) => (
                            <Card key={candidato.id} className="border-l-4 border-l-primary">
                                <CardHeader>
                                    <div className="flex justify-between items-start">
                                        <div className="flex gap-4 flex-1">
                                            <div className="flex-shrink-0">
                                                {candidato.foto ? (
                                                    <img
                                                        src={candidato.foto}
                                                        alt={candidato.candidate_name}
                                                        className="w-16 h-16 rounded-full object-cover"
                                                    />
                                                ) : (
                                                    <div className="w-16 h-16 rounded-full bg-primary/10 flex items-center justify-center">
                                                        <User className="h-8 w-8 text-primary" />
                                                    </div>
                                                )}
                                            </div>
                                            <div className="flex-1">
                                                <CardTitle className="text-xl">{candidato.candidate_name}</CardTitle>
                                                <CardDescription>{candidato.candidate_email}</CardDescription>
                                                {candidato.candidate_phone && (
                                                    <p className="text-sm text-muted-foreground mt-1">
                                                        {candidato.candidate_phone}
                                                    </p>
                                                )}
                                                {candidato.summary && (
                                                    <p className="text-sm text-muted-foreground mt-2 line-clamp-2">
                                                        {candidato.summary}
                                                    </p>
                                                )}
                                            </div>
                                        </div>
                                        <div className="flex flex-col items-end gap-2">
                                            <div className="flex items-center gap-2">
                                                <Star className="h-5 w-5 text-yellow-500 fill-yellow-500" />
                                                <span className="text-2xl font-bold">{candidato.score}</span>
                                                <span className="text-muted-foreground">/100</span>
                                            </div>
                                            <div className="text-xs text-muted-foreground">
                                                {candidato.anos_experiencia} años exp.
                                            </div>
                                            {candidato.contactado && (
                                                <Badge variant="default">
                                                    <CheckCircle2 className="h-3 w-3 mr-1" />
                                                    Contactado
                                                </Badge>
                                            )}
                                            {candidato.feedback?.resultado && (
                                                <Badge variant={candidato.feedback.resultado === 'contratado' ? 'default' : 'outline'}>
                                                    {candidato.feedback.resultado === 'contratado' && <Check className="h-3 w-3 mr-1" />}
                                                    {candidato.feedback.resultado === 'rechazado' && <XCircle className="h-3 w-3 mr-1" />}
                                                    {candidato.feedback.resultado === 'entrevistado' && <Users className="h-3 w-3 mr-1" />}
                                                    {candidato.feedback.resultado === 'contratado' ? 'Contratado' : 
                                                     candidato.feedback.resultado === 'rechazado' ? 'Rechazado' : 'Entrevistado'}
                                                </Badge>
                                            )}
                                        </div>
                                    </div>
                                </CardHeader>
                                <CardContent>
                                    <div className="space-y-4">
                                        {/* Habilidades */}
                                        <div className="grid md:grid-cols-2 gap-4">
                                            <div>
                                                <Label className="text-green-600 font-semibold mb-2 block">
                                                    Habilidades Coincidentes ({candidato.skills_coincidentes.length})
                                                </Label>
                                                <div className="flex flex-wrap gap-1">
                                                    {candidato.skills_coincidentes.map((skill, idx) => (
                                                        <Badge key={idx} variant="default" className="bg-green-500">
                                                            {skill}
                                                        </Badge>
                                                    ))}
                                                </div>
                                            </div>
                                            <div>
                                                <Label className="text-red-600 font-semibold mb-2 block">
                                                    Habilidades Faltantes ({candidato.skills_faltantes.length})
                                                </Label>
                                                <div className="flex flex-wrap gap-1">
                                                    {candidato.skills_faltantes.map((skill, idx) => (
                                                        <Badge key={idx} variant="destructive">
                                                            {skill}
                                                        </Badge>
                                                    ))}
                                                </div>
                                            </div>
                                        </div>

                                        {/* Scores detallados */}
                                        <div className="flex gap-4 text-sm">
                                            <div>
                                                <span className="text-muted-foreground">Similitud: </span>
                                                <span className="font-semibold">{candidato.similarity_score}%</span>
                                            </div>
                                            {candidato.ml_score && (
                                                <div>
                                                    <span className="text-muted-foreground">ML Score: </span>
                                                    <span className="font-semibold">{candidato.ml_score}%</span>
                                                </div>
                                            )}
                                        </div>

                                        {/* Acciones */}
                                        <div className="flex gap-2 pt-4 border-t">
                                            <Button 
                                                variant="outline" 
                                                size="sm"
                                                onClick={() => window.open(`/api/resumes/${candidato.resume_id}/view`, '_blank')}
                                            >
                                                <Eye className="h-4 w-4 mr-2" />
                                                Ver CV
                                            </Button>
                                            <Button 
                                                variant="ghost" 
                                                size="sm"
                                                onClick={() => window.open(`/api/resumes/${candidato.resume_id}/download`, '_blank')}
                                                title="Descargar CV"
                                            >
                                                <Download className="h-4 w-4" />
                                            </Button>
                                            {!candidato.contactado ? (
                                                <Dialog open={openDialog === candidato.matching_id} onOpenChange={(open) => {
                                                    if (!open) {
                                                        setOpenDialog(null);
                                                        setMensajePersonalizado('');
                                                    }
                                                }}>
                                                    <DialogTrigger asChild>
                                                        <Button
                                                            variant="default"
                                                            size="sm"
                                                            onClick={() => setOpenDialog(candidato.matching_id)}
                                                        >
                                                            <Mail className="h-4 w-4 mr-2" />
                                                            Contactar
                                                        </Button>
                                                    </DialogTrigger>
                                                    <DialogContent>
                                                        <DialogHeader>
                                                            <DialogTitle>Contactar Candidato</DialogTitle>
                                                            <DialogDescription>
                                                                Enviar un mensaje personalizado a {candidato.candidate_name}
                                                            </DialogDescription>
                                                        </DialogHeader>
                                                        <div className="space-y-4">
                                                            <div>
                                                                <Label htmlFor="mensaje_personalizado">Mensaje (Opcional)</Label>
                                                                <textarea
                                                                    id="mensaje_personalizado"
                                                                    value={mensajePersonalizado}
                                                                    onChange={(e) => setMensajePersonalizado(e.target.value)}
                                                                    className="w-full min-h-[100px] px-3 py-2 border rounded-md mt-1"
                                                                    placeholder="Mensaje personalizado para el candidato..."
                                                                    maxLength={1000}
                                                                />
                                                                <InputError message={errors?.mensaje_personalizado} />
                                                            </div>
                                                            <Button
                                                                onClick={() => handleContactar(candidato)}
                                                                disabled={contactando === candidato.matching_id}
                                                                className="w-full"
                                                            >
                                                                {contactando === candidato.matching_id ? 'Enviando...' : 'Enviar Contacto'}
                                                            </Button>
                                                        </div>
                                                    </DialogContent>
                                                </Dialog>
                                            ) : (
                                                <div className="flex gap-2">
                                                    <Badge variant="outline" className="flex items-center">
                                                        <CheckCircle2 className="h-3 w-3 mr-1" />
                                                        Ya contactado
                                                    </Badge>
                                                    <Dialog open={feedbackDialog === candidato.matching_id} onOpenChange={(open) => {
                                                        if (!open) {
                                                            setFeedbackDialog(null);
                                                            setFeedbackResultado('');
                                                            setFeedbackComentarios('');
                                                        }
                                                    }}>
                                                        <DialogTrigger asChild>
                                                            <Button
                                                                variant="outline"
                                                                size="sm"
                                                                onClick={() => setFeedbackDialog(candidato.matching_id)}
                                                            >
                                                                <Users className="h-4 w-4 mr-2" />
                                                                Feedback
                                                            </Button>
                                                        </DialogTrigger>
                                                        <DialogContent>
                                                            <DialogHeader>
                                                                <DialogTitle>Dar Feedback</DialogTitle>
                                                                <DialogDescription>
                                                                    Marca el resultado para {candidato.candidate_name}
                                                                </DialogDescription>
                                                            </DialogHeader>
                                                            <div className="space-y-4">
                                                                <div>
                                                                    <Label>Resultado</Label>
                                                                    <Select
                                                                        value={feedbackResultado}
                                                                        onValueChange={(value) => setFeedbackResultado(value as 'contratado' | 'rechazado' | 'entrevistado')}
                                                                    >
                                                                        <SelectTrigger>
                                                                            <SelectValue placeholder="Selecciona un resultado" />
                                                                        </SelectTrigger>
                                                                        <SelectContent>
                                                                            <SelectItem value="contratado">
                                                                                <span className="flex items-center gap-2">
                                                                                    <Check className="h-4 w-4 text-green-500" />
                                                                                    Contratado
                                                                                </span>
                                                                            </SelectItem>
                                                                            <SelectItem value="rechazado">
                                                                                <span className="flex items-center gap-2">
                                                                                    <XCircle className="h-4 w-4 text-red-500" />
                                                                                    Rechazado
                                                                                </span>
                                                                            </SelectItem>
                                                                            <SelectItem value="entrevistado">
                                                                                <span className="flex items-center gap-2">
                                                                                    <Users className="h-4 w-4 text-blue-500" />
                                                                                    Entrevistado
                                                                                </span>
                                                                            </SelectItem>
                                                                        </SelectContent>
                                                                    </Select>
                                                                </div>
                                                                <div>
                                                                    <Label htmlFor="comentarios">Comentarios (Opcional)</Label>
                                                                    <textarea
                                                                        id="comentarios"
                                                                        value={feedbackComentarios}
                                                                        onChange={(e) => setFeedbackComentarios(e.target.value)}
                                                                        className="w-full min-h-[100px] px-3 py-2 border rounded-md mt-1"
                                                                        placeholder="Comentarios sobre el candidato..."
                                                                        maxLength={1000}
                                                                    />
                                                                </div>
                                                                <Button
                                                                    onClick={() => handleFeedback(candidato)}
                                                                    disabled={enviandoFeedback || !feedbackResultado}
                                                                    className="w-full"
                                                                >
                                                                    {enviandoFeedback ? 'Guardando...' : 'Guardar Feedback'}
                                                                </Button>
                                                            </div>
                                                        </DialogContent>
                                                    </Dialog>
                                                </div>
                                            )}
                                        </div>
                                    </div>
                                </CardContent>
                            </Card>
                        ))
                    )}
                </div>

                {/* Paginación */}
                {pagination.last_page > 1 && (
                    <div className="flex justify-center gap-2">
                        <Button
                            variant="outline"
                            disabled={pagination.current_page === 1}
                            onClick={() => router.get(`/job-postings/${jobPosting.id}/candidatos?page=${pagination.current_page - 1}`)}
                        >
                            Anterior
                        </Button>
                        <span className="flex items-center px-4">
                            Página {pagination.current_page} de {pagination.last_page}
                        </span>
                        <Button
                            variant="outline"
                            disabled={pagination.current_page === pagination.last_page}
                            onClick={() => router.get(`/job-postings/${jobPosting.id}/candidatos?page=${pagination.current_page + 1}`)}
                        >
                            Siguiente
                        </Button>
                    </div>
                )}
            </div>
        </AppLayout>
    );
}

