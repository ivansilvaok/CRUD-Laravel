<h3 class="mb-4 text-center">
    {{$Modo=='crear' ? 'Agregar Empleado':'Modificar empleado'}}
</h3>

<div class="container" style="max-width: 500px;">
    <div class="card shadow p-4">

        <div class="form-group mb-3">
            <label for="Nombre" class="form-label">Nombre</label>
            <input type="text" class="form-control {{$errors->has('Nombre')? 'is-invalid' : ''}} " name="Nombre" id="Nombre"
                value="{{ isset($empleado->Nombre)?$empleado->Nombre:old('Nombre')}}">
        
        {!! $errors->first('Nombre',' <div class="invalid-feedback">:message</div>')!!}


       
        
        </div>

        <div class="form-group mb-3">
            <label for="ApellidoPaterno" class="form-label">Apellido Paterno</label>
            <input type="text" class="form-control {{$errors->has('ApellidoPaterno')? 'is-invalid' : ''}}" name="ApellidoPaterno" id="ApellidoPaterno"
                value="{{ isset($empleado->ApellidoPaterno)?$empleado->ApellidoPaterno:old('ApellidoPaterno')}}">
                 {!! $errors->first('ApellidoPaterno',' <div class="invalid-feedback">:message</div>')!!}
        </div>

        <div class="form-group mb-3">
            <label for="ApellidoMaterno" class="form-label">Apellido Materno</label>
            <input type="text" class="form-control {{$errors->has('ApellidoMaterno')? 'is-invalid' : ''}}" name="ApellidoMaterno" id="ApellidoMaterno"
                value="{{ isset($empleado->ApellidoMaterno)?$empleado->ApellidoMaterno:old('ApellidoMaterno')}}">
                 {!! $errors->first('ApellidoPaterno',' <div class="invalid-feedback">:message</div>')!!}
        </div>

        <div class="form-group mb-3">
            <label for="Correo" class="form-label">Correo</label>
            <input type="email" class="form-control {{$errors->has('Correo')? 'is-invalid' : ''}}" name="Correo" id="Correo"
                value="{{ isset($empleado->Correo)?$empleado->Correo:old('Correo')}}">
                {!! $errors->first('Correo',' <div class="invalid-feedback">:message</div>')!!}
        </div>

        <div class="form-group mb-3">
            <label for="Foto" class="form-label">Foto</label>

            @if(isset($empleado->Foto))
                <div class="mb-2 text-center">
                    <img src="{{asset('storage').'/'.$empleado->Foto}}" 
                         class="img-thumbnail" 
                         width="200">
                </div>
            @endif

            <input type="file" class="form-control {{$errors->has('Foto')? 'is-invalid' : ''}}" name="Foto" id="Foto">
            {!! $errors->first('Foto',' <div class="invalid-feedback">:message</div>')!!}
        </div>

        <div class="d-flex justify-content-between mt-4">
            <input type="submit" 
                   class="btn btn-primary"
                   value="{{$Modo=='crear' ? 'Agregar':'Modificar'}}">

            <a href="{{url('empleados')}}" class="btn btn-secondary">
                Regresar
            </a>
        </div>

    </div>
</div>