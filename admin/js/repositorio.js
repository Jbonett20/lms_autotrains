const li = document.querySelector('.repositorio');
if (li) {
    li.addEventListener('click', function() {
        console.log('Se hizo click en el repositorio');
        
        $.ajax({ 
            url: './controllers/repositorioControllers.php',
            data: {opcn: 'repositorio'},
            type: 'post',
            dataType: "json",
            success: function(data) {
                console.log(data);
                
                if (data.success && data.url) {
                    // Redirigir a Repositorio con el token
                    window.open(data.url, '_blank');
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error al generar el acceso',
                        text: 'No se pudo generar el token de acceso',
                        confirmButtonColor: '#9b9b9b'
                    });
                }
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error de conexión',
                    text: 'No se pudo conectar con el servidor',
                    confirmButtonColor: '#9b9b9b'
                });
            }
        });
    });
}