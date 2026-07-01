<div id="modalAgregar" class="modal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class=" modal-content">
      <!-- Modal Header -->
      <div class="modal-header">
        <h2 class="font-medium text-base mr-auto">AGREGAR CURSO</h2>
        <a data-tw-dismiss="modal" href="javascript:;" id="cerrarModalAgregar">
          <i data-feather="x" class="w-8 h-8 text-slate-400"></i>
        </a>
      </div>
      <!-- Modal Header -->

      <div class="modal-body p-0">
        <div class="p-5">
          <!-- Formulario -->
          <form id="frmAgregar" class="validate-form">
            <div class="grid grid-cols-12 gap-2">
              <div class="mt-2 md:col-span-6 col-span-12">
                <label for="curso" class="form-label">CURSO</label>
                <input id="curso" name="curso" type="text" class="form-control form-control-rounded"
                  placeholder="CURSO">
              </div>
              <div class="mt-2 md:col-span-6 col-span-12">
                <label for="codigo" class="form-label">CÓDIGO</label>
                <input id="codigo" name="codigo" type="text" class="form-control form-control-rounded"
                  placeholder="CÓDIGO">
              </div>
            </div>

            <div class="grid grid-cols-12 gap-2">
              <div class="mt-2 md:col-span-6 col-span-12">
                <label for="tipo_curso">TIPO CURSO</label>
                <select id="tipo_curso" name="tipo_curso" data-placeholder="Buscar..."
                  class="w-full form-control-rounded">

                </select>
              </div>
              <div class="mt-2 md:col-span-6 col-span-12">
                <label for="imagen">IMAGEN</label>
                <input id="imagen" name="imagen" type="file" class="form-control form-control-rounded"
                  placeholder="IMAGEN">
              </div>
            </div>

            <div class="grid grid-cols-12 gap-2">
              <div class="mt-2 md:col-span-6 col-span-12">
                <label for="cargo">TRAYECTORIAS</label>
                <select id="cargo" name="cargo" data-placeholder="Buscar..." class="w-full form-control-rounded"
                  autocomplete="off" multiple>

                </select>
              </div>
              <div class="mt-2 md:col-span-6 col-span-12">
                <label for="nivel">NIVEL</label>
                <select id="nivel" name="nivel" data-placeholder="Buscar..." class="w-full form-control-rounded">

                </select>
              </div>
            </div>

            <div class="grid grid-cols-12 gap-2">
              <div class="mt-2 md:col-span-6 col-span-12">
                <label for="estado">ESTADO</label>
                <select id="estado" name="estado" data-placeholder="Buscar..." class="w-full form-control-rounded"
                  autocomplete="off">

                </select>
              </div>
              <div class="mt-2 md:col-span-6 col-span-12">
                <label for="especialidad">ESPECIALIDAD</label>
                <select id="especialidad" name="especialidad" data-placeholder="Buscar..."
                  class="w-full form-control-rounded">

                </select>
              </div>
            </div>

            <div class="grid grid-cols-12 gap-2">
              <div class="mt-2 md:col-span-12 col-span-12">
                <label for="prerrequisitos">PRERREQUISITOS</label>
                <select id="prerrequisitos" name="prerrequisitos" data-placeholder="Buscar..."
                  class="w-full form-control-rounded">=
                </select>
              </div>
            </div>
            <div class="grid grid-cols-12 gap-2">
              <div class="mt-2 md:col-span-12 col-span-12">
                <label for="objetivo">OBJETIVO</label>
                <textarea class="form-control" name="objetivo" id="objetivo" cols="30" rows="5"></textarea>
              </div>
            </div>
            <div class="grid grid-cols-12 gap-2">
              <div class="mt-2 md:col-span-12 col-span-12">
                <label for="descripcion">DESCRIPCIÓN</label>
                <textarea class="form-control" name="descripcion" id="descripcion" cols="30" rows="5"></textarea>
              </div>
            </div>
          </form>
          <!-- End Formulario -->
        </div>

        <div class="px-5 pb-8">
          <div class="grid grid-cols-12 gap-2">
            <button id="Agregar" type="button" class="md:col-span-3 w-32 col-span-12 btn btn-primary">GUARDAR</button>
          </div>
        </div>
      </div>
    </div>
  </div>