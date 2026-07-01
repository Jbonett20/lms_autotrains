$(document).ready(
    function(){
       
        
    });

    function verProgresoCursos(cursoID) {
        $.ajax({
            type: "POST",
            url: "controllers/progresoDetalle.php",
            data: { cursoID: cursoID },
            dataType: "json",
            success: function (response) {
                if (response) {
                    mostrarModal(response);
                }
            },
            error: function (xhr, status, error) {
                console.log("Error en la solicitud: " + error);
            }
        });
    }
    
    function insertarEstilosTabla() {
        if (!document.getElementById("estilosTablaProgreso")) {
            const style = document.createElement("style");
            style.id = "estilosTablaProgreso";
            style.innerHTML = `
                .table-wrapper {
                    width: 100%;
                    overflow-x: auto;
                }
    
                .styled-table {
                    width: 100%;
                    border-collapse: collapse;
                    margin: auto;
                    font-size: 16px;
                    font-family: 'Segoe UI', sans-serif;
                    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
                }
    
                .styled-table thead {
                    background-color: #bd272c;
                    color: #ffffff;
                    text-align: left;
                }
    
                .styled-table th, .styled-table td {
                    padding: 5px 5px;
                    border: 1px solid #ddd;
                }
    
                .styled-table tbody tr {
                    border-bottom: 1px solid #ddd;
                }
    
                .styled-table tbody tr:nth-of-type(even) {
                    background-color: #f3f3f3;
                }
    
                .styled-table tbody tr:hover {
                    background-color: #f1f1f1;
                }
    
                #tableprogress {
                    width: 100%;
                }
            `;
            document.head.appendChild(style);
        }
    }
    
    function mostrarModal(data) {
        insertarEstilosTabla(); 
    
        let modal = document.getElementById("modalProgreso");
        let modalContent = document.getElementById("modalContent");
    
        let html = `
            <h2 style="text-align:center; margin-bottom: 20px;">Progreso</h2>
            <div class="table-wrapper">
            <table id="tableprogress" class="styled-table">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Nombre del Curso</th>
                        <th>Tipo</th>
                        <th>Fecha Creación</th>
                        <th>Resultado</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>`;
                    
        if (data.length > 0) {
            data.forEach(curso => {
                html += `
                    <tr>
                        <td>${curso.newcode}</td>
                        <td>${curso.course}</td>
                        <td>${curso.type}</td>
                        <td>${curso.fechacreacion ? curso.fechacreacion : "N/A"}</td>
                        <td>${curso.score ?? "0"}</td>
                        <td>${curso.status}</td>
                    </tr>`;
            });
        } else {
            html += `<tr><td colspan="6" style="text-align:center;">No hay cursos disponibles</td></tr>`;
        }
    
        html += `
                </tbody>
            </table>
            </div>
        `;
    
        modalContent.innerHTML = html;
        modal.style.display = "block";
    }
    
    function cerrarModal() {
        document.getElementById("modalProgreso").style.display = "none";
    }
    