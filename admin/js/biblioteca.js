$(document).ready(function () {
  mostrar_botones()

  // Búsqueda en tiempo real
  $('#searchBiblioteca').on('keyup', function () {
    const searchTerm = $(this).val().toLowerCase();

    $('#contenido ul li').each(function () {
      const cardTitle = $(this).find('.info-libro-titulo').text().toLowerCase();
      const cardContent = $(this).find('.portada-titulo').text().toLowerCase();
      const cardText = cardTitle + ' ' + cardContent;

      if (cardText.includes(searchTerm)) {
        $(this).fadeIn(300);
      } else {
        $(this).fadeOut(300);
      }
    });
  });

});




function like(id) {
  var audio = document.getElementById("audio");
  audio.play();
  console.log('dadsd');
  $.ajax({
    url: 'controllers/biblioteca.php',
    type: 'POST',
    dataType: 'json',
    data: { opcn: 'like', id: id }
  })
    .done(function (data) {
      console.log(data);
      if (!data.error) {
        console.log(data)
        $('#like_' + id).html(data.likes);
      }
    })
    .fail(function () {
      console.log('error')
    })
}

function view(id) {

  $.ajax({
    url: 'controllers/biblioteca.php',
    type: 'POST',
    dataType: 'json',
    data: { opcn: 'views', id: id }
  })
    .done(function (data) {
      console.log(data);
      if (!data.error) {
        console.log(data)
        $('#views_' + id).html(data.views);
      }
    })
    .fail(function () {

    })
}
function mostrar_botones() {
  console.log("mostar boton")
  $.ajax({
    url: 'controllers/biblioteca.php',
    type: 'POST',
    dataType: 'json',
    data: { opcn: 'mostrar_botones' },
  })
    .done(function (res) {
      console.log(res)
      let tr = ""

      // Agregar botón "Todos" primero
      tr += `
           <a id="boton_menu" class="btn" data-specialty-id="all" onclick="filtroTodos()"
              style="background: white; color: #6c757d; border: 2px solid #e9ecef; padding: 10px 20px; 
              border-radius: 25px; font-weight: 600; transition: all 0.3s ease; cursor: pointer;
              box-shadow: 0 2px 5px rgba(0,0,0,0.05);">
              <i class="fa fa-th" style="margin-right: 5px;"></i>Todos
           </a>
      `

      res.forEach(el => {
        tr += `
           <a id="boton_menu" class="btn" data-specialty-id="${el.specialty_id}" onclick="filtro(${el.specialty_id})"
              style="background: white; color: #6c757d; border: 2px solid #e9ecef; padding: 10px 20px; 
              border-radius: 25px; font-weight: 600; transition: all 0.3s ease; cursor: pointer;
              box-shadow: 0 2px 5px rgba(0,0,0,0.05);">
              ${el.specialty}
           </a>
           `
      });
      $('#botones_menu').html(tr);

      highlightLinkBasedOnSpecialty()
    })



    .fail(function () {
      console.log("error");
    })

}

function filtro(specialtyId) {
  console.log("boton filtro");
  console.log(specialtyId);

  var token = getToken(); // Obtener el token
  var baseUrl = "biblioteca.php";
  var queryString = "?token=" + encodeURIComponent(token) + "&specialty_id=" + encodeURIComponent(specialtyId);
  var newUrl = baseUrl + queryString;

  // Redirigir a la nueva URL
  window.location.href = newUrl;
}

function filtroTodos() {
  console.log("mostrando todos los libros");

  var token = getToken(); // Obtener el token
  var baseUrl = "biblioteca.php";
  var queryString = "?token=" + encodeURIComponent(token);
  var newUrl = baseUrl + queryString;

  // Redirigir a la nueva URL sin specialty_id
  window.location.href = newUrl;
}

function getToken() {
  // Implementa la lógica para obtener el token
  // Puede ser una llamada a una API, una generación aleatoria, o cualquier otro método que prefieras
  // Aquí se muestra un ejemplo simple de generación aleatoria
  return Math.random().toString(36).substr(2);
}

function highlightLinkBasedOnSpecialty() {
  // Obtener los parámetros de la URL
  const urlParams = new URLSearchParams(window.location.search);
  const specialtyId = urlParams.get('specialty_id'); // Capturar el parámetro "specialty_id"

  if (specialtyId) {
    // Seleccionar el enlace correspondiente
    const link = document.querySelector(`a[data-specialty-id="${specialtyId}"]`);

    // Cambiar el fondo del enlace si existe
    if (link) {
      link.style.setProperty("background-color", "#d65050", "important");
      link.style.setProperty("border-color", "#d65050", "important");
      link.style.setProperty("color", "white", "important");
      link.style.setProperty("box-shadow", "0 4px 12px rgba(214, 80, 80, 0.4)", "important");
      link.style.setProperty("transform", "translateY(-2px)", "important");
      console.log("si llegas")
    } else {
      console.warn(`No se encontró ningún enlace con specialty_id=${specialtyId}`);
    }
  } else {
    // Si no hay specialty_id, resaltar el botón "Todos"
    const linkAll = document.querySelector(`a[data-specialty-id="all"]`);
    if (linkAll) {
      linkAll.style.setProperty("background-color", "#d65050", "important");
      linkAll.style.setProperty("border-color", "#d65050", "important");
      linkAll.style.setProperty("color", "white", "important");
      linkAll.style.setProperty("box-shadow", "0 4px 12px rgba(214, 80, 80, 0.4)", "important");
      linkAll.style.setProperty("transform", "translateY(-2px)", "important");
    }
  }

  // Agregar efecto hover a todos los botones
  document.querySelectorAll('#botones_menu a').forEach(btn => {
    btn.addEventListener('mouseenter', function () {
      if (!this.style.backgroundColor.includes('rgb(214, 80, 80)')) {
        this.style.backgroundColor = '#f8f9fa';
        this.style.borderColor = '#d65050';
        this.style.color = '#d65050';
        this.style.transform = 'translateY(-2px)';
        this.style.boxShadow = '0 4px 12px rgba(214, 80, 80, 0.2)';
      }
    });
    btn.addEventListener('mouseleave', function () {
      if (!this.style.backgroundColor.includes('rgb(214, 80, 80)')) {
        this.style.backgroundColor = 'white';
        this.style.borderColor = '#e9ecef';
        this.style.color = '#6c757d';
        this.style.transform = 'translateY(0)';
        this.style.boxShadow = '0 2px 5px rgba(0,0,0,0.05)';
      }
    });
  });
}