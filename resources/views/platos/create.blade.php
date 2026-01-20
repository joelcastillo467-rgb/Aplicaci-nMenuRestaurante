<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('platos.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-4">
                        <label for="nombre" class="form-label">
                            <i class="fas fa-utensils"></i> Nombre del Plato <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               class="form-control @error('nombre') is-invalid @enderror" 
                               id="nombre" 
                               name="nombre" 
                               value="{{ old('nombre') }}" 
                               placeholder="Ingrese el nombre del plato" 
                               required>
                    </div>

                    <div class="mb-4">
                        <label for="descripcion" class="form-label">
                            <i class="fas fa-align-left"></i> Descripción <span class="text-danger">*</span>
                        </label>
                        <textarea class="form-control @error('descripcion') is-invalid @enderror" 
                                  id="descripcion" 
                                  name="descripcion" 
                                  placeholder="Ingrese la descripción" 
                                  required>{{ old('descripcion') }}</textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label for="precio" class="form-label">
                                <i class="fas fa-dollar-sign"></i> Precio <span class="text-danger">*</span>
                            </label>
                            <input type="number" step="0.01" 
                                   class="form-control @error('precio') is-invalid @enderror" 
                                   id="precio" 
                                   name="precio" 
                                   value="{{ old('precio') }}" 
                                   placeholder="0.00" 
                                   required>
                        </div>

                        <div class="col-md-6 mb-4">
                            <label for="categoria" class="form-label">
                                <i class="fas fa-tag"></i> Categoría <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control @error('categoria') is-invalid @enderror" 
                                   id="categoria" 
                                   name="categoria" 
                                   value="{{ old('categoria') }}" 
                                   placeholder="Ej: Postres" 
                                   required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="imagen" class="form-label">
                            <i class="fas fa-image"></i> Imagen del Plato
                        </label>
                        <input type="file" 
                               class="form-control @error('imagen') is-invalid @enderror" 
                               id="imagen" 
                               name="imagen" 
                               accept="image/*">
                    </div>

                    <div class="text-center">
                        <button type="submit" class="btn btn-primary">Guardar Plato</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>