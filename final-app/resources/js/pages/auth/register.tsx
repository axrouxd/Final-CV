import { login } from '@/routes';
import { store } from '@/routes/register';
import { Form, Head } from '@inertiajs/react';
import { useState } from 'react';
import { IdCard, Building2, User } from 'lucide-react';

import InputError from '@/components/input-error';
import TextLink from '@/components/text-link';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import AuthLayout from '@/layouts/auth-layout';

type TipoRegistro = 'persona' | 'empresa';

export default function Register() {
    const [tipoRegistro, setTipoRegistro] = useState<TipoRegistro>('persona');
    const [sector, setSector] = useState<string>('');
    const [tamanoEmpresa, setTamanoEmpresa] = useState<string>('');

    return (
        <AuthLayout
            title="Crear Cuenta"
            description="Selecciona el tipo de registro y completa tus datos"
        >
            <Head title="Registro" />
            
            {/* Selector de tipo de registro */}
            <div className="mb-6 flex gap-2 rounded-lg border p-1">
                <button
                    type="button"
                    onClick={() => {
                        setTipoRegistro('persona');
                        setSector('');
                        setTamanoEmpresa('');
                    }}
                    className={`flex-1 flex items-center justify-center gap-2 rounded-md px-4 py-2 text-sm font-medium transition-colors ${
                        tipoRegistro === 'persona'
                            ? 'bg-primary text-primary-foreground'
                            : 'text-muted-foreground hover:bg-muted'
                    }`}
                >
                    <User className="h-4 w-4" />
                    Persona Natural
                </button>
                <button
                    type="button"
                    onClick={() => {
                        setTipoRegistro('empresa');
                        setSector('');
                        setTamanoEmpresa('');
                    }}
                    className={`flex-1 flex items-center justify-center gap-2 rounded-md px-4 py-2 text-sm font-medium transition-colors ${
                        tipoRegistro === 'empresa'
                            ? 'bg-primary text-primary-foreground'
                            : 'text-muted-foreground hover:bg-muted'
                    }`}
                >
                    <Building2 className="h-4 w-4" />
                    Empresa
                </button>
            </div>

            <Form
                {...store.form()}
                resetOnSuccess={['password', 'password_confirmation']}
                disableWhileProcessing
                className="flex flex-col gap-6"
                data={{ 
                    tipo_registro: tipoRegistro,
                    sector: sector || undefined,
                    tamano_empresa: tamanoEmpresa || undefined,
                }}
            >
                {({ processing, errors }) => (
                    <>
                        <input type="hidden" name="tipo_registro" value={tipoRegistro} />
                        
                        <div className="grid gap-6">
                            {tipoRegistro === 'persona' ? (
                                // Formulario Persona Natural
                                <>
                                    <div className="grid gap-2">
                                        <Label htmlFor="dni" className="flex items-center gap-2">
                                            <IdCard className="h-4 w-4" />
                                            DNI *
                                        </Label>
                                        <Input
                                            id="dni"
                                            type="text"
                                            required
                                            autoFocus
                                            tabIndex={1}
                                            name="dni"
                                            placeholder="12345678"
                                            className="h-11"
                                            maxLength={8}
                                            pattern="[0-9]{8}"
                                        />
                                        <InputError message={errors.dni} />
                                        <p className="text-xs text-muted-foreground">
                                            8 dígitos sin espacios ni guiones
                                        </p>
                                    </div>

                            <div className="grid grid-cols-2 gap-4">
                                <div className="grid gap-2">
                                    <Label htmlFor="nombres">Nombres *</Label>
                                    <Input
                                        id="nombres"
                                        type="text"
                                        required
                                        tabIndex={2}
                                        name="nombres"
                                        placeholder="Juan"
                                        className="h-11"
                                    />
                                    <InputError message={errors.nombres} />
                                </div>

                                <div className="grid gap-2">
                                    <Label htmlFor="apellidos">Apellidos *</Label>
                                    <Input
                                        id="apellidos"
                                        type="text"
                                        required
                                        tabIndex={3}
                                        name="apellidos"
                                        placeholder="Pérez"
                                        className="h-11"
                                    />
                                    <InputError message={errors.apellidos} />
                                </div>
                            </div>

                            <div className="grid gap-2">
                                <Label htmlFor="email">Correo electrónico *</Label>
                                <Input
                                    id="email"
                                    type="email"
                                    required
                                    tabIndex={4}
                                    autoComplete="email"
                                    name="email"
                                    placeholder="correo@ejemplo.com"
                                    className="h-11"
                                />
                                <InputError message={errors.email} />
                            </div>

                            <div className="grid gap-2">
                                <Label htmlFor="telefono">Teléfono</Label>
                                <Input
                                    id="telefono"
                                    type="tel"
                                    tabIndex={5}
                                    autoComplete="tel"
                                    name="telefono"
                                    placeholder="+51 987654321"
                                    className="h-11"
                                />
                                <InputError message={errors.telefono} />
                            </div>

                            <div className="grid gap-2">
                                <Label htmlFor="direccion">Dirección</Label>
                                <Input
                                    id="direccion"
                                    type="text"
                                    tabIndex={6}
                                    autoComplete="street-address"
                                    name="direccion"
                                    placeholder="Calle, número, distrito"
                                    className="h-11"
                                />
                                <InputError message={errors.direccion} />
                            </div>

                            <div className="grid gap-2">
                                <Label htmlFor="fecha_nacimiento">Fecha de nacimiento</Label>
                                <Input
                                    id="fecha_nacimiento"
                                    type="date"
                                    tabIndex={7}
                                    name="fecha_nacimiento"
                                    className="h-11"
                                    max={new Date().toISOString().split('T')[0]}
                                />
                                <InputError message={errors.fecha_nacimiento} />
                            </div>

                                    <div className="grid gap-2">
                                        <Label htmlFor="password">Contraseña *</Label>
                                        <Input
                                            id="password"
                                            type="password"
                                            required
                                            tabIndex={8}
                                            autoComplete="new-password"
                                            name="password"
                                            placeholder="Contraseña"
                                            className="h-11"
                                        />
                                        <InputError message={errors.password} />
                                    </div>

                                    <div className="grid gap-2">
                                        <Label htmlFor="password_confirmation">
                                            Confirmar contraseña *
                                        </Label>
                                        <Input
                                            id="password_confirmation"
                                            type="password"
                                            required
                                            tabIndex={9}
                                            autoComplete="new-password"
                                            name="password_confirmation"
                                            placeholder="Confirmar contraseña"
                                            className="h-11"
                                        />
                                        <InputError
                                            message={errors.password_confirmation}
                                        />
                                    </div>
                                </>
                            ) : (
                                // Formulario Empresa
                                <>
                                    <div className="grid gap-2">
                                        <Label htmlFor="ruc" className="flex items-center gap-2">
                                            <IdCard className="h-4 w-4" />
                                            RUC *
                                        </Label>
                                        <Input
                                            id="ruc"
                                            type="text"
                                            required
                                            autoFocus
                                            tabIndex={1}
                                            name="ruc"
                                            placeholder="20123456789"
                                            className="h-11"
                                            maxLength={11}
                                            pattern="[0-9]{11}"
                                        />
                                        <InputError message={errors.ruc} />
                                        <p className="text-xs text-muted-foreground">
                                            11 dígitos (RUC peruano)
                                        </p>
                                    </div>

                                    <div className="grid gap-2">
                                        <Label htmlFor="razon_social">Razón Social *</Label>
                                        <Input
                                            id="razon_social"
                                            type="text"
                                            required
                                            tabIndex={2}
                                            name="razon_social"
                                            placeholder="Ejemplo S.A.C."
                                            className="h-11"
                                        />
                                        <InputError message={errors.razon_social} />
                                    </div>

                                    <div className="grid gap-2">
                                        <Label htmlFor="nombre_comercial">Nombre Comercial</Label>
                                        <Input
                                            id="nombre_comercial"
                                            type="text"
                                            tabIndex={3}
                                            name="nombre_comercial"
                                            placeholder="Ejemplo Comercial"
                                            className="h-11"
                                        />
                                        <InputError message={errors.nombre_comercial} />
                                    </div>

                                    <div className="grid gap-2">
                                        <Label htmlFor="email_corporativo">Email Corporativo *</Label>
                                        <Input
                                            id="email_corporativo"
                                            type="email"
                                            required
                                            tabIndex={4}
                                            autoComplete="email"
                                            name="email_corporativo"
                                            placeholder="contacto@empresa.com"
                                            className="h-11"
                                        />
                                        <InputError message={errors.email_corporativo} />
                                        <p className="text-xs text-muted-foreground">
                                            Email corporativo (no dominios públicos como gmail, hotmail)
                                        </p>
                                    </div>

                                    <div className="grid grid-cols-2 gap-4">
                                        <div className="grid gap-2">
                                            <Label htmlFor="telefono_fijo">Teléfono Fijo</Label>
                                            <Input
                                                id="telefono_fijo"
                                                type="tel"
                                                tabIndex={5}
                                                name="telefono_fijo"
                                                placeholder="01 2345678"
                                                className="h-11"
                                            />
                                            <InputError message={errors.telefono_fijo} />
                                        </div>

                                        <div className="grid gap-2">
                                            <Label htmlFor="telefono_movil">Teléfono Móvil</Label>
                                            <Input
                                                id="telefono_movil"
                                                type="tel"
                                                tabIndex={6}
                                                name="telefono_movil"
                                                placeholder="987654321"
                                                className="h-11"
                                            />
                                            <InputError message={errors.telefono_movil} />
                                        </div>
                                    </div>

                                    <div className="grid grid-cols-2 gap-4">
                                        <div className="grid gap-2">
                                            <Label htmlFor="sector">Sector *</Label>
                                            <Select 
                                                value={sector} 
                                                onValueChange={setSector}
                                                required
                                            >
                                                <SelectTrigger className="h-11" id="sector">
                                                    <SelectValue placeholder="Selecciona sector" />
                                                </SelectTrigger>
                                                <SelectContent>
                                                    <SelectItem value="TI">TI</SelectItem>
                                                    <SelectItem value="Salud">Salud</SelectItem>
                                                    <SelectItem value="Educación">Educación</SelectItem>
                                                    <SelectItem value="Finanzas">Finanzas</SelectItem>
                                                    <SelectItem value="Retail">Retail</SelectItem>
                                                    <SelectItem value="Manufactura">Manufactura</SelectItem>
                                                    <SelectItem value="Servicios">Servicios</SelectItem>
                                                    <SelectItem value="Construcción">Construcción</SelectItem>
                                                    <SelectItem value="Transporte">Transporte</SelectItem>
                                                    <SelectItem value="Turismo">Turismo</SelectItem>
                                                    <SelectItem value="Agropecuario">Agropecuario</SelectItem>
                                                    <SelectItem value="Otro">Otro</SelectItem>
                                                </SelectContent>
                                            </Select>
                                            <input type="hidden" name="sector" value={sector} />
                                            <InputError message={errors.sector} />
                                        </div>

                                        <div className="grid gap-2">
                                            <Label htmlFor="tamano_empresa">Tamaño Empresa *</Label>
                                            <Select 
                                                value={tamanoEmpresa} 
                                                onValueChange={setTamanoEmpresa}
                                                required
                                            >
                                                <SelectTrigger className="h-11" id="tamano_empresa">
                                                    <SelectValue placeholder="Selecciona tamaño" />
                                                </SelectTrigger>
                                                <SelectContent>
                                                    <SelectItem value="Micro">Micro</SelectItem>
                                                    <SelectItem value="Pequeña">Pequeña</SelectItem>
                                                    <SelectItem value="Mediana">Mediana</SelectItem>
                                                    <SelectItem value="Grande">Grande</SelectItem>
                                                </SelectContent>
                                            </Select>
                                            <input type="hidden" name="tamano_empresa" value={tamanoEmpresa} />
                                            <InputError message={errors.tamano_empresa} />
                                        </div>
                                    </div>

                                    <div className="grid gap-2">
                                        <Label htmlFor="direccion">Dirección</Label>
                                        <Input
                                            id="direccion"
                                            type="text"
                                            tabIndex={7}
                                            autoComplete="street-address"
                                            name="direccion"
                                            placeholder="Calle, número, distrito"
                                            className="h-11"
                                        />
                                        <InputError message={errors.direccion} />
                                    </div>

                                    <div className="grid gap-2">
                                        <Label htmlFor="password">Contraseña *</Label>
                                        <Input
                                            id="password"
                                            type="password"
                                            required
                                            tabIndex={8}
                                            autoComplete="new-password"
                                            name="password"
                                            placeholder="Mín. 8 caracteres, mayúscula, número y símbolo"
                                            className="h-11"
                                        />
                                        <InputError message={errors.password} />
                                        <p className="text-xs text-muted-foreground">
                                            Mínimo 8 caracteres, debe incluir mayúscula, número y símbolo
                                        </p>
                                    </div>

                                    <div className="grid gap-2">
                                        <Label htmlFor="password_confirmation">
                                            Confirmar contraseña *
                                        </Label>
                                        <Input
                                            id="password_confirmation"
                                            type="password"
                                            required
                                            tabIndex={9}
                                            autoComplete="new-password"
                                            name="password_confirmation"
                                            placeholder="Confirmar contraseña"
                                            className="h-11"
                                        />
                                        <InputError
                                            message={errors.password_confirmation}
                                        />
                                    </div>
                                </>
                            )}

                            <Button
                                type="submit"
                                className="mt-2 w-full h-11 text-base font-medium"
                                tabIndex={10}
                                data-test="register-user-button"
                                disabled={processing}
                            >
                                {processing && <Spinner />}
                                {tipoRegistro === 'persona' ? 'Crear Cuenta' : 'Registrar Empresa'}
                            </Button>
                        </div>

                        <div className="text-center text-sm text-muted-foreground">
                            ¿Ya tienes una cuenta?{' '}
                            <TextLink href={login()} tabIndex={7}>
                                Iniciar Sesión
                            </TextLink>
                        </div>
                    </>
                )}
            </Form>
        </AuthLayout>
    );
}
