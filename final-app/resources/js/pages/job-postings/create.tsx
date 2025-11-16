import AppLayout from '@/layouts/app-layout';
import { Head, useForm, usePage } from '@inertiajs/react';
import { useState } from 'react';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import InputError from '@/components/input-error';
import { ArrowLeft, Plus, X } from 'lucide-react';
import { Link } from '@inertiajs/react';

interface SkillTag {
    id: string;
    value: string;
}

export default function CreateJobPosting() {
    const [skills, setSkills] = useState<SkillTag[]>([]);
    const [currentSkill, setCurrentSkill] = useState('');
    const [preferredSkills, setPreferredSkills] = useState<SkillTag[]>([]);
    const [currentPreferredSkill, setCurrentPreferredSkill] = useState('');

    const { data, setData, post, processing, errors, reset } = useForm({
        title: '',
        description: '',
        required_skills: [] as string[],
        preferred_skills: [] as string[],
        min_experience_years: undefined as number | undefined,
        max_experience_years: undefined as number | undefined,
        employment_type: '',
        modalidad: '',
        ciudad: '',
        location: '',
        salary_min: undefined as number | undefined,
        salary_max: undefined as number | undefined,
        closing_date: '',
        department: '',
        education_level: '',
    });

    const addSkill = (skill: string, type: 'required' | 'preferred') => {
        if (!skill.trim()) return;
        
        const skillLower = skill.trim().toLowerCase();
        const skillList = type === 'required' ? skills : preferredSkills;
        
        // Evitar duplicados
        if (skillList.some(s => s.value.toLowerCase() === skillLower)) return;
        
        const newSkill: SkillTag = {
            id: Date.now().toString(),
            value: skill.trim(),
        };
        
        if (type === 'required') {
            const newSkills = [...skills, newSkill];
            setSkills(newSkills);
            setData('required_skills', newSkills.map(s => s.value));
            setCurrentSkill('');
        } else {
            const newSkills = [...preferredSkills, newSkill];
            setPreferredSkills(newSkills);
            setData('preferred_skills', newSkills.map(s => s.value));
            setCurrentPreferredSkill('');
        }
    };

    const removeSkill = (id: string, type: 'required' | 'preferred') => {
        if (type === 'required') {
            const newSkills = skills.filter(s => s.id !== id);
            setSkills(newSkills);
            setData('required_skills', newSkills.map(s => s.value));
        } else {
            const newSkills = preferredSkills.filter(s => s.id !== id);
            setPreferredSkills(newSkills);
            setData('preferred_skills', newSkills.map(s => s.value));
        }
    };

    const handleSubmit = (e: React.FormEvent) => {
        e.preventDefault();
        post('/job-postings', {
            onSuccess: () => {
                reset();
                setSkills([]);
                setPreferredSkills([]);
            },
        });
    };

    return (
        <AppLayout>
            <Head title="Crear Oferta de Trabajo" />
            
            <div className="container mx-auto py-6 space-y-6">
                <div className="flex items-center gap-4">
                    <Link href="/job-postings">
                        <Button variant="ghost" size="sm">
                            <ArrowLeft className="h-4 w-4 mr-2" />
                            Volver
                        </Button>
                    </Link>
                    <div>
                        <h1 className="text-3xl font-bold">Crear Oferta de Trabajo</h1>
                        <p className="text-muted-foreground">Completa todos los campos para publicar tu oferta</p>
                    </div>
                </div>

                <form onSubmit={handleSubmit} className="space-y-6">
                    <div className="grid gap-6 md:grid-cols-2">
                        {/* Título */}
                        <div className="md:col-span-2">
                            <Label htmlFor="title">Título del Puesto *</Label>
                            <Input
                                id="title"
                                value={data.title}
                                onChange={(e) => setData('title', e.target.value)}
                                placeholder="Ej: Desarrollador Full Stack Senior"
                                className="h-11"
                                required
                            />
                            <InputError message={errors.title} />
                        </div>

                        {/* Descripción (Rich Text - por ahora textarea) */}
                        <div className="md:col-span-2">
                            <Label htmlFor="description">Descripción *</Label>
                            <textarea
                                id="description"
                                value={data.description}
                                onChange={(e) => setData('description', e.target.value)}
                                placeholder="Describe el puesto, responsabilidades, beneficios..."
                                className="w-full min-h-[150px] px-3 py-2 border rounded-md resize-y"
                                required
                            />
                            <InputError message={errors.description} />
                            <p className="text-xs text-muted-foreground mt-1">
                                Mínimo 50 caracteres. Puedes usar formato HTML básico.
                            </p>
                        </div>

                        {/* Habilidades Requeridas */}
                        <div className="md:col-span-2">
                            <Label htmlFor="required_skills">Habilidades Técnicas Requeridas *</Label>
                            <div className="flex gap-2 mb-2">
                                <Input
                                    id="required_skills"
                                    value={currentSkill}
                                    onChange={(e) => setCurrentSkill(e.target.value)}
                                    onKeyDown={(e) => {
                                        if (e.key === 'Enter') {
                                            e.preventDefault();
                                            addSkill(currentSkill, 'required');
                                        }
                                    }}
                                    placeholder="Ej: Python, React, AWS"
                                    className="h-11"
                                />
                                <Button
                                    type="button"
                                    onClick={() => addSkill(currentSkill, 'required')}
                                    variant="outline"
                                >
                                    <Plus className="h-4 w-4" />
                                </Button>
                            </div>
                            <div className="flex flex-wrap gap-2">
                                {skills.map((skill) => (
                                    <div
                                        key={skill.id}
                                        className="flex items-center gap-1 bg-primary/10 text-primary px-3 py-1 rounded-full text-sm"
                                    >
                                        {skill.value}
                                        <button
                                            type="button"
                                            onClick={() => removeSkill(skill.id, 'required')}
                                            className="ml-1 hover:text-destructive"
                                        >
                                            <X className="h-3 w-3" />
                                        </button>
                                    </div>
                                ))}
                            </div>
                            <InputError message={errors.required_skills} />
                            <p className="text-xs text-muted-foreground mt-1">
                                Mínimo 3 habilidades requeridas. Presiona Enter o click en + para agregar.
                            </p>
                        </div>

                        {/* Habilidades Preferidas */}
                        <div className="md:col-span-2">
                            <Label htmlFor="preferred_skills">Habilidades Preferidas (Opcional)</Label>
                            <div className="flex gap-2 mb-2">
                                <Input
                                    id="preferred_skills"
                                    value={currentPreferredSkill}
                                    onChange={(e) => setCurrentPreferredSkill(e.target.value)}
                                    onKeyDown={(e) => {
                                        if (e.key === 'Enter') {
                                            e.preventDefault();
                                            addSkill(currentPreferredSkill, 'preferred');
                                        }
                                    }}
                                    placeholder="Ej: Docker, Kubernetes, GraphQL"
                                    className="h-11"
                                />
                                <Button
                                    type="button"
                                    onClick={() => addSkill(currentPreferredSkill, 'preferred')}
                                    variant="outline"
                                >
                                    <Plus className="h-4 w-4" />
                                </Button>
                            </div>
                            <div className="flex flex-wrap gap-2">
                                {preferredSkills.map((skill) => (
                                    <div
                                        key={skill.id}
                                        className="flex items-center gap-1 bg-secondary text-secondary-foreground px-3 py-1 rounded-full text-sm"
                                    >
                                        {skill.value}
                                        <button
                                            type="button"
                                            onClick={() => removeSkill(skill.id, 'preferred')}
                                            className="ml-1 hover:text-destructive"
                                        >
                                            <X className="h-3 w-3" />
                                        </button>
                                    </div>
                                ))}
                            </div>
                        </div>

                        {/* Años de Experiencia */}
                        <div>
                            <Label htmlFor="min_experience_years">Años de Experiencia Mínimos</Label>
                            <Input
                                id="min_experience_years"
                                type="number"
                                min="0"
                                max="50"
                                value={data.min_experience_years || ''}
                                onChange={(e) => setData('min_experience_years', e.target.value ? parseInt(e.target.value) : undefined)}
                                className="h-11"
                            />
                            <InputError message={errors.min_experience_years} />
                        </div>

                        <div>
                            <Label htmlFor="max_experience_years">Años de Experiencia Máximos</Label>
                            <Input
                                id="max_experience_years"
                                type="number"
                                min="0"
                                max="50"
                                value={data.max_experience_years || ''}
                                onChange={(e) => setData('max_experience_years', e.target.value ? parseInt(e.target.value) : undefined)}
                                className="h-11"
                            />
                            <InputError message={errors.max_experience_years} />
                        </div>

                        {/* Ubicación y Modalidad */}
                        <div>
                            <Label htmlFor="modalidad">Modalidad *</Label>
                            <Select
                                value={data.modalidad}
                                onValueChange={(value) => setData('modalidad', value)}
                                required
                            >
                                <SelectTrigger className="h-11">
                                    <SelectValue placeholder="Selecciona modalidad" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="remoto">Remoto</SelectItem>
                                    <SelectItem value="presencial">Presencial</SelectItem>
                                    <SelectItem value="hibrido">Híbrido</SelectItem>
                                </SelectContent>
                            </Select>
                            <input type="hidden" name="modalidad" value={data.modalidad} />
                            <InputError message={errors.modalidad} />
                        </div>

                        <div>
                            <Label htmlFor="ciudad">Ciudad {data.modalidad !== 'remoto' && '*'}</Label>
                            <Input
                                id="ciudad"
                                value={data.ciudad}
                                onChange={(e) => setData('ciudad', e.target.value)}
                                placeholder="Ej: Lima, Arequipa"
                                className="h-11"
                                required={data.modalidad !== 'remoto'}
                            />
                            <InputError message={errors.ciudad} />
                        </div>

                        {/* Tipo de Contrato */}
                        <div>
                            <Label htmlFor="employment_type">Tipo de Contrato *</Label>
                            <Select
                                value={data.employment_type}
                                onValueChange={(value) => setData('employment_type', value)}
                                required
                            >
                                <SelectTrigger className="h-11">
                                    <SelectValue placeholder="Selecciona tipo" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="full-time">Tiempo Completo</SelectItem>
                                    <SelectItem value="part-time">Medio Tiempo</SelectItem>
                                    <SelectItem value="contract">Contrato</SelectItem>
                                    <SelectItem value="temporal">Temporal</SelectItem>
                                </SelectContent>
                            </Select>
                            <input type="hidden" name="employment_type" value={data.employment_type} />
                            <InputError message={errors.employment_type} />
                        </div>

                        {/* Salario */}
                        <div>
                            <Label htmlFor="salary_min">Salario Mínimo (Opcional)</Label>
                            <Input
                                id="salary_min"
                                type="number"
                                min="0"
                                step="0.01"
                                value={data.salary_min || ''}
                                onChange={(e) => setData('salary_min', e.target.value ? parseFloat(e.target.value) : undefined)}
                                placeholder="0.00"
                                className="h-11"
                            />
                            <InputError message={errors.salary_min} />
                        </div>

                        <div>
                            <Label htmlFor="salary_max">Salario Máximo (Opcional)</Label>
                            <Input
                                id="salary_max"
                                type="number"
                                min="0"
                                step="0.01"
                                value={data.salary_max || ''}
                                onChange={(e) => setData('salary_max', e.target.value ? parseFloat(e.target.value) : undefined)}
                                placeholder="0.00"
                                className="h-11"
                            />
                            <InputError message={errors.salary_max} />
                        </div>

                        {/* Fecha Límite */}
                        <div>
                            <Label htmlFor="closing_date">Fecha Límite *</Label>
                            <Input
                                id="closing_date"
                                type="date"
                                value={data.closing_date}
                                onChange={(e) => setData('closing_date', e.target.value)}
                                min={new Date().toISOString().split('T')[0]}
                                className="h-11"
                                required
                            />
                            <InputError message={errors.closing_date} />
                        </div>

                        {/* Departamento */}
                        <div>
                            <Label htmlFor="department">Departamento</Label>
                            <Input
                                id="department"
                                value={data.department}
                                onChange={(e) => setData('department', e.target.value)}
                                placeholder="Ej: Tecnología, RRHH"
                                className="h-11"
                            />
                        </div>

                        {/* Nivel Educativo */}
                        <div>
                            <Label htmlFor="education_level">Nivel Educativo</Label>
                            <Input
                                id="education_level"
                                value={data.education_level}
                                onChange={(e) => setData('education_level', e.target.value)}
                                placeholder="Ej: Universitario, Técnico"
                                className="h-11"
                            />
                        </div>
                    </div>

                    <div className="flex gap-4 justify-end">
                        <Link href="/job-postings">
                            <Button type="button" variant="outline">
                                Cancelar
                            </Button>
                        </Link>
                        <Button type="submit" disabled={processing} className="min-w-[150px]">
                            {processing ? 'Publicando...' : 'Publicar Oferta'}
                        </Button>
                    </div>
                </form>
            </div>
        </AppLayout>
    );
}

