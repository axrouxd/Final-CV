import AppLayout from '@/layouts/app-layout';
import { Head } from '@inertiajs/react';
import { useState, useRef, DragEvent } from 'react';
import { Button } from '@/components/ui/button';
import { Label } from '@/components/ui/label';
import InputError from '@/components/input-error';
import { ArrowLeft, Upload, FileText, X, CheckCircle2, Loader2 } from 'lucide-react';
import { Link, router, usePage } from '@inertiajs/react';
import FlashMessage from '@/components/flash-message';

export default function CreateResume() {
    const fileInputRef = useRef<HTMLInputElement>(null);
    const [file, setFile] = useState<File | null>(null);
    const [preview, setPreview] = useState<string | null>(null);
    const [isDragging, setIsDragging] = useState(false);

    const page = usePage();
    const { flash } = page.props as { flash?: { success?: string; error?: string } };
    const errors = (page.props as { errors?: { file?: string } }).errors || {};
    const [processing, setProcessing] = useState(false);

    const handleDragEnter = (e: DragEvent<HTMLDivElement>) => {
        e.preventDefault();
        e.stopPropagation();
        setIsDragging(true);
    };

    const handleDragLeave = (e: DragEvent<HTMLDivElement>) => {
        e.preventDefault();
        e.stopPropagation();
        setIsDragging(false);
    };

    const handleDragOver = (e: DragEvent<HTMLDivElement>) => {
        e.preventDefault();
        e.stopPropagation();
    };

    const handleDrop = (e: DragEvent<HTMLDivElement>) => {
        e.preventDefault();
        e.stopPropagation();
        setIsDragging(false);

        const droppedFile = e.dataTransfer.files[0];
        if (droppedFile) {
            handleFileSelect(droppedFile);
        }
    };

    const handleFileSelect = (selectedFile: File) => {
        // Validar tipo de archivo
        const allowedTypes = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'image/jpeg', 'image/jpg', 'image/png'];
        if (!allowedTypes.includes(selectedFile.type)) {
            alert('Tipo de archivo no permitido. Solo se aceptan PDF, DOC, DOCX, JPG, JPEG o PNG.');
            return;
        }

        // Validar tamaño (5MB)
        if (selectedFile.size > 5 * 1024 * 1024) {
            alert('El archivo es demasiado grande. El tamaño máximo es 5MB.');
            return;
        }

        setFile(selectedFile);

        // Crear preview si es imagen
        if (selectedFile.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = (e) => {
                setPreview(e.target?.result as string);
            };
            reader.readAsDataURL(selectedFile);
        } else {
            setPreview(null);
        }
    };

    const handleFileInputChange = (e: React.ChangeEvent<HTMLInputElement>) => {
        const selectedFile = e.target.files?.[0];
        if (selectedFile) {
            handleFileSelect(selectedFile);
        }
    };

    const removeFile = () => {
        setFile(null);
        setPreview(null);
        if (fileInputRef.current) {
            fileInputRef.current.value = '';
        }
    };

    const handleSubmit = (e: React.FormEvent) => {
        e.preventDefault();
        
        if (!file) {
            alert('Por favor, selecciona un archivo.');
            return;
        }

        setProcessing(true);
        const formData = new FormData();
        formData.append('file', file);

        router.post('/resumes', formData, {
            forceFormData: true,
            onSuccess: () => {
                setFile(null);
                setPreview(null);
                setProcessing(false);
            },
            onError: () => {
                setProcessing(false);
            },
        });
    };

    const getFileIcon = () => {
        if (!file) return <FileText className="h-12 w-12 text-muted-foreground" />;
        
        if (file.type === 'application/pdf') {
            return <FileText className="h-12 w-12 text-red-500" />;
        } else if (file.type.includes('word') || file.type.includes('document')) {
            return <FileText className="h-12 w-12 text-blue-500" />;
        } else if (file.type.startsWith('image/')) {
            return <FileText className="h-12 w-12 text-green-500" />;
        }
        return <FileText className="h-12 w-12 text-muted-foreground" />;
    };

    const formatFileSize = (bytes: number): string => {
        if (bytes < 1024) return bytes + ' B';
        if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(2) + ' KB';
        return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
    };

    return (
        <AppLayout>
            <Head title="Subir CV" />
            <FlashMessage success={flash?.success} error={flash?.error} />
            
            <div className="container mx-auto py-6 space-y-6">
                <div className="flex items-center gap-4">
                    <Link href="/resumes">
                        <Button variant="ghost" size="sm">
                            <ArrowLeft className="h-4 w-4 mr-2" />
                            Volver
                        </Button>
                    </Link>
                    <div>
                        <h1 className="text-3xl font-bold">Subir Currículum</h1>
                        <p className="text-muted-foreground">Sube tu CV para análisis con IA</p>
                    </div>
                </div>

                <form onSubmit={handleSubmit} className="space-y-6">
                    <div className="space-y-2">
                        <Label htmlFor="file">Archivo CV</Label>
                        <p className="text-sm text-muted-foreground">
                            Formatos soportados: PDF, DOC, DOCX, JPG, JPEG, PNG (máximo 5MB)
                        </p>
                        
                        <div
                            className={`border-2 border-dashed rounded-lg p-8 text-center transition-colors ${
                                isDragging
                                    ? 'border-primary bg-primary/5'
                                    : 'border-muted-foreground/25 hover:border-primary/50'
                            }`}
                            onDragEnter={handleDragEnter}
                            onDragLeave={handleDragLeave}
                            onDragOver={handleDragOver}
                            onDrop={handleDrop}
                        >
                            {!file ? (
                                <div className="space-y-4">
                                    <div className="flex justify-center">
                                        <Upload className="h-12 w-12 text-muted-foreground" />
                                    </div>
                                    <div>
                                        <p className="text-sm font-medium">
                                            Arrastra y suelta tu archivo aquí
                                        </p>
                                        <p className="text-sm text-muted-foreground mt-1">
                                            o haz clic para seleccionar
                                        </p>
                                    </div>
                                    <Button
                                        type="button"
                                        variant="outline"
                                        onClick={() => fileInputRef.current?.click()}
                                    >
                                        Seleccionar archivo
                                    </Button>
                                    <input
                                        ref={fileInputRef}
                                        type="file"
                                        name="file"
                                        id="file"
                                        accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                                        onChange={handleFileInputChange}
                                        className="hidden"
                                    />
                                </div>
                            ) : (
                                <div className="space-y-4">
                                    <div className="flex justify-center">
                                        {preview ? (
                                            <img
                                                src={preview}
                                                alt="Preview"
                                                className="max-h-64 rounded-lg border"
                                            />
                                        ) : (
                                            getFileIcon()
                                        )}
                                    </div>
                                    <div className="space-y-2">
                                        <div className="flex items-center justify-center gap-2">
                                            <CheckCircle2 className="h-5 w-5 text-green-500" />
                                            <p className="font-medium">{file.name}</p>
                                        </div>
                                        <p className="text-sm text-muted-foreground">
                                            {formatFileSize(file.size)}
                                        </p>
                                        <Button
                                            type="button"
                                            variant="outline"
                                            size="sm"
                                            onClick={removeFile}
                                        >
                                            <X className="h-4 w-4 mr-2" />
                                            Eliminar archivo
                                        </Button>
                                    </div>
                                </div>
                            )}
                        </div>
                        <InputError message={errors.file} />
                    </div>

                    <div className="flex gap-4">
                        <Button type="submit" disabled={processing || !file} className="flex-1">
                            {processing ? (
                                <>
                                    <Loader2 className="h-4 w-4 mr-2 animate-spin" />
                                    Procesando...
                                </>
                            ) : (
                                <>
                                    <Upload className="h-4 w-4 mr-2" />
                                    Analizar CV
                                </>
                            )}
                        </Button>
                        <Button
                            type="button"
                            variant="outline"
                            onClick={() => {
                                removeFile();
                                reset();
                            }}
                            disabled={processing}
                        >
                            Cancelar
                        </Button>
                    </div>
                </form>

                <div className="bg-muted/50 rounded-lg p-6 space-y-4">
                    <h3 className="font-semibold">¿Qué sucede después de subir tu CV?</h3>
                    <ul className="space-y-2 text-sm text-muted-foreground">
                        <li className="flex items-start gap-2">
                            <CheckCircle2 className="h-4 w-4 text-primary mt-0.5 flex-shrink-0" />
                            <span>Tu CV será analizado con inteligencia artificial para extraer información relevante.</span>
                        </li>
                        <li className="flex items-start gap-2">
                            <CheckCircle2 className="h-4 w-4 text-primary mt-0.5 flex-shrink-0" />
                            <span>Se generará un perfil estructurado con tus habilidades, experiencia y educación.</span>
                        </li>
                        <li className="flex items-start gap-2">
                            <CheckCircle2 className="h-4 w-4 text-primary mt-0.5 flex-shrink-0" />
                            <span>Se buscarán coincidencias automáticas con ofertas de trabajo activas.</span>
                        </li>
                        <li className="flex items-start gap-2">
                            <CheckCircle2 className="h-4 w-4 text-primary mt-0.5 flex-shrink-0" />
                            <span>Recibirás una notificación por email y WebSocket con los resultados.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </AppLayout>
    );
}

