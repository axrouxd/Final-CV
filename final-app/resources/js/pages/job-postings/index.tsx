import AppLayout from '@/layouts/app-layout';
import { Head, Link, usePage } from '@inertiajs/react';
import { useState } from 'react';
import FlashMessage from '@/components/flash-message';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Dialog, DialogContent, DialogDescription, DialogHeader, DialogTitle, DialogTrigger } from '@/components/ui/dialog';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { type JobPosting } from '@/lib/api';
import { jobPostingsApi } from '@/lib/api';
import { router } from '@inertiajs/react';
import { Plus } from 'lucide-react';
import { useJobPostings } from '@/hooks/use-job-postings';

interface Props {
    jobPostings: { data: JobPosting[]; current_page: number; last_page: number; total: number };
}

export default function JobPostingsIndex({ jobPostings }: Props) {
    const { flash, auth } = usePage().props as { 
        flash?: { success?: string; error?: string };
        auth?: { user: { role: string } };
    };
    const isReclutador = auth?.user?.role === 'reclutador';
    const [creating, setCreating] = useState(false);
    const { createJobPosting } = useJobPostings();
    const [formData, setFormData] = useState({
        title: '',
        description: '',
        required_skills: '' as string | string[],
        preferred_skills: '' as string | string[],
        department: '',
        location: '',
        employment_type: '',
        min_experience_years: undefined as number | undefined,
        education_level: '',
    });

    const handleCreate = (e: React.FormEvent) => {
        e.preventDefault();
        setCreating(true);

        // Convertir skills de string a array
        const data: Partial<JobPosting> = {
            title: formData.title,
            description: formData.description,
            department: formData.department || undefined,
            location: formData.location || undefined,
            employment_type: formData.employment_type || undefined,
            min_experience_years: formData.min_experience_years,
            education_level: formData.education_level || undefined,
            required_skills: typeof formData.required_skills === 'string' 
                ? formData.required_skills.split(',').map(s => s.trim()).filter(Boolean)
                : formData.required_skills,
            preferred_skills: typeof formData.preferred_skills === 'string' && formData.preferred_skills
                ? formData.preferred_skills.split(',').map(s => s.trim()).filter(Boolean)
                : undefined,
        };

        createJobPosting(data, () => {
            setCreating(false);
            setFormData({
                title: '',
                description: '',
                required_skills: '',
                preferred_skills: '',
                department: '',
                location: '',
                employment_type: '',
                min_experience_years: undefined,
                education_level: '',
            });
        });
    };

    return (
        <AppLayout>
            <Head title="Ofertas de Trabajo" />
            
            <FlashMessage success={flash?.success} error={flash?.error} />
            
            <div className="container mx-auto py-6 space-y-6">
                <div className="flex justify-between items-center">
                    <div>
                        <h1 className="text-3xl font-bold">Ofertas de Trabajo</h1>
                        <p className="text-muted-foreground">Gestiona las ofertas y encuentra los mejores candidatos</p>
                    </div>
                    
                    {isReclutador && (
                        <Dialog>
                            <DialogTrigger asChild>
                                <Button>
                                    <Plus className="mr-2 h-4 w-4" />
                                    Nueva Oferta
                                </Button>
                            </DialogTrigger>
                        <DialogContent className="max-w-2xl max-h-[90vh] overflow-y-auto">
                            <DialogHeader>
                                <DialogTitle>Crear Oferta de Trabajo</DialogTitle>
                                <DialogDescription>
                                    Completa los detalles de la oferta de trabajo
                                </DialogDescription>
                            </DialogHeader>
                            <form onSubmit={handleCreate}>
                                <div className="space-y-4">
                                    <div>
                                        <Label htmlFor="title">Título *</Label>
                                        <Input
                                            id="title"
                                            value={formData.title}
                                            onChange={(e) => setFormData({ ...formData, title: e.target.value })}
                                            required
                                        />
                                    </div>
                                    <div>
                                        <Label htmlFor="description">Descripción *</Label>
                                        <textarea
                                            id="description"
                                            className="w-full min-h-[100px] px-3 py-2 border rounded-md"
                                            value={formData.description}
                                            onChange={(e) => setFormData({ ...formData, description: e.target.value })}
                                            required
                                        />
                                    </div>
                                    <div className="grid grid-cols-2 gap-4">
                                        <div>
                                            <Label htmlFor="department">Departamento</Label>
                                            <Input
                                                id="department"
                                                value={formData.department || ''}
                                                onChange={(e) => setFormData({ ...formData, department: e.target.value })}
                                            />
                                        </div>
                                        <div>
                                            <Label htmlFor="location">Ubicación</Label>
                                            <Input
                                                id="location"
                                                value={formData.location || ''}
                                                onChange={(e) => setFormData({ ...formData, location: e.target.value })}
                                            />
                                        </div>
                                    </div>
                                    <div>
                                        <Label htmlFor="employment_type">Tipo de Empleo</Label>
                                        <Select
                                            value={formData.employment_type || undefined}
                                            onValueChange={(value) => setFormData({ ...formData, employment_type: value })}
                                        >
                                            <SelectTrigger>
                                                <SelectValue placeholder="Selecciona tipo" />
                                            </SelectTrigger>
                                            <SelectContent>
                                                <SelectItem value="full-time">Tiempo Completo</SelectItem>
                                                <SelectItem value="part-time">Medio Tiempo</SelectItem>
                                                <SelectItem value="contract">Contrato</SelectItem>
                                            </SelectContent>
                                        </Select>
                                    </div>
                                    <div>
                                        <Label htmlFor="required_skills">Habilidades Requeridas * (separadas por comas)</Label>
                                        <Input
                                            id="required_skills"
                                            placeholder="Ej: Python, JavaScript, React"
                                            value={typeof formData.required_skills === 'string' ? formData.required_skills : ''}
                                            onChange={(e) => setFormData({ ...formData, required_skills: e.target.value })}
                                            required
                                        />
                                    </div>
                                    <div>
                                        <Label htmlFor="preferred_skills">Habilidades Preferidas (separadas por comas)</Label>
                                        <Input
                                            id="preferred_skills"
                                            placeholder="Ej: Docker, AWS, Kubernetes"
                                            value={typeof formData.preferred_skills === 'string' ? formData.preferred_skills : ''}
                                            onChange={(e) => setFormData({ ...formData, preferred_skills: e.target.value })}
                                        />
                                    </div>
                                    <div className="grid grid-cols-2 gap-4">
                                        <div>
                                            <Label htmlFor="min_experience_years">Años de Experiencia Mínimos</Label>
                                            <Input
                                                id="min_experience_years"
                                                type="number"
                                                min="0"
                                                value={formData.min_experience_years || ''}
                                                onChange={(e) => setFormData({ ...formData, min_experience_years: parseInt(e.target.value) || undefined })}
                                            />
                                        </div>
                                        <div>
                                            <Label htmlFor="education_level">Nivel Educativo</Label>
                                            <Input
                                                id="education_level"
                                                placeholder="Ej: Universitario, Técnico"
                                                value={formData.education_level || ''}
                                                onChange={(e) => setFormData({ ...formData, education_level: e.target.value })}
                                            />
                                        </div>
                                    </div>
                                    <Button type="submit" disabled={creating} className="w-full">
                                        {creating ? 'Creando...' : 'Crear Oferta'}
                                    </Button>
                                </div>
                            </form>
                        </DialogContent>
                    </Dialog>
                    )}
                </div>

                <div className="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                    {jobPostings.data.map((jobPosting) => (
                        <Card key={jobPosting.id}>
                            <CardHeader>
                                <div className="flex justify-between items-start">
                                    <div className="flex-1">
                                        <CardTitle className="text-lg">{jobPosting.title}</CardTitle>
                                        <CardDescription>
                                            {jobPosting.department && `${jobPosting.department} • `}
                                            {jobPosting.location || 'Remoto'}
                                        </CardDescription>
                                    </div>
                                    {jobPosting.is_active && (
                                        <Badge variant="default">Activa</Badge>
                                    )}
                                </div>
                            </CardHeader>
                            <CardContent>
                                <div className="space-y-2 text-sm">
                                    <p className="text-muted-foreground line-clamp-3">
                                        {jobPosting.description}
                                    </p>
                                    {jobPosting.required_skills && jobPosting.required_skills.length > 0 && (
                                        <div>
                                            <span className="text-muted-foreground">Habilidades requeridas: </span>
                                            <div className="flex flex-wrap gap-1 mt-1">
                                                {jobPosting.required_skills.slice(0, 3).map((skill, idx) => (
                                                    <Badge key={idx} variant="secondary" className="text-xs">
                                                        {skill}
                                                    </Badge>
                                                ))}
                                                {jobPosting.required_skills.length > 3 && (
                                                    <Badge variant="secondary" className="text-xs">
                                                        +{jobPosting.required_skills.length - 3}
                                                    </Badge>
                                                )}
                                            </div>
                                        </div>
                                    )}
                                    <div className="pt-2 border-t">
                                        <div className="flex justify-between items-center">
                                            <span className="text-muted-foreground">
                                                {(jobPosting as any).resume_analyses_count || 0} análisis
                                            </span>
                                            <Link href={`/job-postings/${jobPosting.id}`}>
                                                <Button variant="outline" size="sm">
                                                    Ver Detalles
                                                </Button>
                                            </Link>
                                        </div>
                                    </div>
                                </div>
                            </CardContent>
                        </Card>
                    ))}
                </div>

                {jobPostings.data.length === 0 && (
                    <Card>
                        <CardContent className="py-12 text-center">
                            <p className="text-muted-foreground">No hay ofertas de trabajo creadas aún</p>
                        </CardContent>
                    </Card>
                )}
            </div>
        </AppLayout>
    );
}

