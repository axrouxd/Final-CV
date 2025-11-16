import AppLayout from '@/layouts/app-layout';
import { Head } from '@inertiajs/react';
import { useState } from 'react';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Dialog, DialogContent, DialogDescription, DialogHeader, DialogTitle, DialogTrigger } from '@/components/ui/dialog';
import { type Document } from '@/lib/api';
import { useDocuments } from '@/hooks/use-documents';
import { Upload, Download, Trash } from 'lucide-react';

interface Props {
    documents: { data: Document[]; current_page: number; last_page: number; total: number };
}

export default function DocumentsIndex({ documents }: Props) {
    const [uploading, setUploading] = useState(false);
    const { createDocument, deleteDocument } = useDocuments();

    const handleUpload = (e: React.FormEvent<HTMLFormElement>) => {
        e.preventDefault();
        setUploading(true);
        
        const formData = new FormData(e.currentTarget);
        
        createDocument(formData, () => {
            setUploading(false);
            (e.target as HTMLFormElement).reset();
        });
    };

    const formatFileSize = (bytes: number) => {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
    };

    return (
        <AppLayout>
            <Head title="Documentos" />
            
            <div className="container mx-auto py-6 space-y-6">
                <div className="flex justify-between items-center">
                    <div>
                        <h1 className="text-3xl font-bold">Gestión de Documentos</h1>
                        <p className="text-muted-foreground">Sube y gestiona tus documentos</p>
                    </div>
                    
                    <Dialog>
                        <DialogTrigger asChild>
                            <Button>
                                <Upload className="mr-2 h-4 w-4" />
                                Subir Documento
                            </Button>
                        </DialogTrigger>
                        <DialogContent>
                            <DialogHeader>
                                <DialogTitle>Subir Documento</DialogTitle>
                                <DialogDescription>
                                    Selecciona un archivo para subir (máximo 10MB)
                                </DialogDescription>
                            </DialogHeader>
                            <form onSubmit={handleUpload}>
                                <div className="space-y-4">
                                    <div>
                                        <Label htmlFor="title">Título</Label>
                                        <Input id="title" name="title" required />
                                    </div>
                                    <div>
                                        <Label htmlFor="file">Archivo</Label>
                                        <Input id="file" name="file" type="file" required />
                                    </div>
                                    <div>
                                        <Label htmlFor="document_type">Tipo</Label>
                                        <Input id="document_type" name="document_type" placeholder="Ej: contrato, certificado" />
                                    </div>
                                    <div>
                                        <Label htmlFor="description">Descripción</Label>
                                        <textarea
                                            id="description"
                                            name="description"
                                            className="w-full min-h-[100px] px-3 py-2 border rounded-md"
                                            placeholder="Descripción opcional"
                                        />
                                    </div>
                                    <Button type="submit" disabled={uploading} className="w-full">
                                        {uploading ? 'Subiendo...' : 'Subir'}
                                    </Button>
                                </div>
                            </form>
                        </DialogContent>
                    </Dialog>
                </div>

                <div className="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                    {documents.data.map((document) => (
                        <Card key={document.id}>
                            <CardHeader>
                                <div className="flex justify-between items-start">
                                    <div className="flex-1">
                                        <CardTitle className="text-lg">{document.title}</CardTitle>
                                        <CardDescription>{document.original_filename}</CardDescription>
                                    </div>
                                    {document.is_processed && (
                                        <Badge variant="default">Procesado</Badge>
                                    )}
                                </div>
                            </CardHeader>
                            <CardContent>
                                <div className="space-y-2 text-sm">
                                    <div className="flex justify-between">
                                        <span className="text-muted-foreground">Tamaño:</span>
                                        <span>{formatFileSize(document.file_size)}</span>
                                    </div>
                                    {document.document_type && (
                                        <div className="flex justify-between">
                                            <span className="text-muted-foreground">Tipo:</span>
                                            <span>{document.document_type}</span>
                                        </div>
                                    )}
                                    <div className="flex justify-between">
                                        <span className="text-muted-foreground">Fecha:</span>
                                        <span>{new Date(document.created_at).toLocaleDateString()}</span>
                                    </div>
                                    {document.analyses && document.analyses.length > 0 && (
                                        <div className="pt-2 border-t">
                                            <div className="text-muted-foreground text-xs">
                                                Categoría: {document.analyses[0]?.document_category || 'N/A'}
                                            </div>
                                        </div>
                                    )}
                                    <div className="flex gap-2 pt-2">
                                        <Button
                                            variant="outline"
                                            size="sm"
                                            onClick={() => window.open(`/api/documents/${document.id}/download`, '_blank')}
                                        >
                                            <Download className="mr-1 h-4 w-4" />
                                            Descargar
                                        </Button>
                                        <Button
                                            variant="destructive"
                                            size="sm"
                                            onClick={() => deleteDocument(document.id)}
                                        >
                                            <Trash className="mr-1 h-4 w-4" />
                                            Eliminar
                                        </Button>
                                    </div>
                                </div>
                            </CardContent>
                        </Card>
                    ))}
                </div>

                {documents.data.length === 0 && (
                    <Card>
                        <CardContent className="py-12 text-center">
                            <p className="text-muted-foreground">No hay documentos subidos aún</p>
                        </CardContent>
                    </Card>
                )}
            </div>
        </AppLayout>
    );
}

