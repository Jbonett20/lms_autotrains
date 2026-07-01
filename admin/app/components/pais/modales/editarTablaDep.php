<!-- Modal -->
<div class="modal fade" id="modalDepart" data-bs-backdrop="static" aria-labelledby="staticBackdropLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Editar Departamento</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="formEditarDepa">
                <div class="modal-body">
                    <div class="row">

                        <div class="col-md-10">
                            <div class="form-group">
                                <label class="control-label">Departamento: </label>
                                <input type="text" id="depar" name="depar" class="form-control" />
                                <input type="hidden" id="idPais" name="idPais" class="form-control" />
                                <input type="hidden" id="idDepartamento" name="idDepartamento" class="form-control" />
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    <button type="submit" class="btn btn-secondary">Editar</button>
                </div>
            </form>
        </div>
    </div>
</div>