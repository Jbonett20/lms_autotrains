/**
 * Módulo de Upload de Archivos para Perfil Extendido
 * Este código se puede integrar al formulario principal cuando se active
 * la funcionalidad de carga de documentos (cédula, pasaporte)
 * 
 * USO:
 * 1. Incluir este archivo en ver_perfil/perfil_extendido.php
 * 2. Agregar atributo data-upload a los inputs file
 * 3. El módulo se encargará automáticamente del upload
 */

(function() {
    'use strict';
    
    /**
     * Configuración del módulo
     */
    const CONFIG = {
        uploadUrl: 'controllers/FileUploadController.php',
        maxFileSize: 5 * 1024 * 1024, // 5MB
        allowedTypes: ['image/jpeg', 'image/png', 'image/jpg', 'application/pdf'],
        allowedExtensions: ['jpg', 'jpeg', 'png', 'pdf']
    };
    
    /**
     * Inicializar módulo de upload
     */
    function init() {
        // Buscar todos los inputs file con data-upload
        const fileInputs = document.querySelectorAll('input[type="file"][data-upload]');
        
        fileInputs.forEach(input => {
            input.addEventListener('change', handleFileSelect);
        });
    }
    
    /**
     * Manejar selección de archivo
     */
    async function handleFileSelect(event) {
        const input = event.target;
        const file = input.files[0];
        
        if (!file) {
            return;
        }
        
        // Obtener tipo de documento del data attribute
        const tipoDocumento = input.getAttribute('data-upload'); // 'cedula' o 'pasaporte'
        
        // Validar archivo
        const validation = validateFile(file);
        if (!validation.valid) {
            showError(input, validation.error);
            input.value = ''; // Limpiar input
            return;
        }
        
        // Mostrar preview si es imagen
        if (file.type.startsWith('image/')) {
            showPreview(input, file);
        }
        
        // Upload automático (opcional, puede ser manual con botón)
        // await uploadFile(file, tipoDocumento, input);
    }
    
    /**
     * Validar archivo antes de subir
     */
    function validateFile(file) {
        // Validar tamaño
        if (file.size > CONFIG.maxFileSize) {
            return {
                valid: false,
                error: `El archivo es muy grande. Máximo ${CONFIG.maxFileSize / (1024 * 1024)}MB`
            };
        }
        
        // Validar tipo MIME
        if (!CONFIG.allowedTypes.includes(file.type)) {
            return {
                valid: false,
                error: 'Tipo de archivo no permitido. Solo JPG, PNG o PDF'
            };
        }
        
        // Validar extensión
        const extension = file.name.split('.').pop().toLowerCase();
        if (!CONFIG.allowedExtensions.includes(extension)) {
            return {
                valid: false,
                error: 'Extensión de archivo no permitida'
            };
        }
        
        return { valid: true };
    }
    
    /**
     * Mostrar preview de imagen
     */
    function showPreview(input, file) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            // Buscar o crear contenedor de preview
            let previewContainer = input.parentElement.querySelector('.file-preview');
            
            if (!previewContainer) {
                previewContainer = document.createElement('div');
                previewContainer.className = 'file-preview';
                input.parentElement.appendChild(previewContainer);
            }
            
            previewContainer.innerHTML = `
                <div class="preview-image">
                    <img src="${e.target.result}" alt="Preview" style="max-width: 200px; max-height: 150px; margin-top: 10px;">
                    <p class="text-muted"><small>${file.name} (${formatFileSize(file.size)})</small></p>
                </div>
            `;
        };
        
        reader.readAsDataURL(file);
    }
    
    /**
     * Subir archivo al servidor
     */
    async function uploadFile(file, tipoDocumento, inputElement) {
        try {
            // Mostrar loading
            showLoading(inputElement, true);
            
            // Crear FormData
            const formData = new FormData();
            formData.append('archivo', file);
            formData.append('tipo', tipoDocumento);
            
            // Enviar al servidor
            const response = await fetch(CONFIG.uploadUrl, {
                method: 'POST',
                body: formData
            });
            
            const result = await response.json();
            
            // Ocultar loading
            showLoading(inputElement, false);
            
            // Manejar resultado
            if (result.success) {
                showSuccess(inputElement, result.message);
                
                // Guardar ruta del archivo en un input hidden para enviar con el formulario
                saveFilePath(tipoDocumento, result.data.ruta);
                
            } else {
                showError(inputElement, result.message);
                inputElement.value = ''; // Limpiar input
            }
            
        } catch (error) {
            showLoading(inputElement, false);
            showError(inputElement, 'Error al subir el archivo: ' + error.message);
            console.error('Upload error:', error);
        }
    }
    
    /**
     * Guardar ruta del archivo en campo hidden
     */
    function saveFilePath(tipo, ruta) {
        const campo = tipo === 'cedula' ? 'rutafotocedula' : 'rutafotopasaporte';
        
        let hiddenInput = document.querySelector(`input[name="${campo}"]`);
        
        if (!hiddenInput) {
            hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = campo;
            document.getElementById('formPerfilExtendido').appendChild(hiddenInput);
        }
        
        hiddenInput.value = ruta;
    }
    
    /**
     * Mostrar indicador de carga
     */
    function showLoading(input, show) {
        let loader = input.parentElement.querySelector('.upload-loader');
        
        if (show) {
            if (!loader) {
                loader = document.createElement('div');
                loader.className = 'upload-loader';
                loader.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Subiendo archivo...';
                input.parentElement.appendChild(loader);
            }
            loader.style.display = 'block';
            input.disabled = true;
        } else {
            if (loader) {
                loader.style.display = 'none';
            }
            input.disabled = false;
        }
    }
    
    /**
     * Mostrar mensaje de error
     */
    function showError(input, message) {
        removeMessages(input);
        
        const errorDiv = document.createElement('div');
        errorDiv.className = 'alert alert-danger alert-dismissible upload-message';
        errorDiv.innerHTML = `
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            ${message}
        `;
        
        input.parentElement.appendChild(errorDiv);
        
        // Auto-remover después de 5 segundos
        setTimeout(() => errorDiv.remove(), 5000);
    }
    
    /**
     * Mostrar mensaje de éxito
     */
    function showSuccess(input, message) {
        removeMessages(input);
        
        const successDiv = document.createElement('div');
        successDiv.className = 'alert alert-success alert-dismissible upload-message';
        successDiv.innerHTML = `
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            <i class="fa fa-check"></i> ${message}
        `;
        
        input.parentElement.appendChild(successDiv);
        
        // Auto-remover después de 5 segundos
        setTimeout(() => successDiv.remove(), 5000);
    }
    
    /**
     * Remover mensajes previos
     */
    function removeMessages(input) {
        const messages = input.parentElement.querySelectorAll('.upload-message');
        messages.forEach(msg => msg.remove());
    }
    
    /**
     * Formatear tamaño de archivo
     */
    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }
    
    /**
     * API pública del módulo
     */
    window.FileUploadModule = {
        init: init,
        uploadFile: uploadFile,
        validateFile: validateFile
    };
    
    // Auto-inicializar cuando el DOM esté listo
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
    
})();

