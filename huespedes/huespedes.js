 
 
document.addEventListener('DOMContentLoaded', function () {
    var botonesMostrar = document.querySelectorAll('.btn-mostrar-opciones');
  
    botonesMostrar.forEach(function (boton) {
      boton.addEventListener('click', function () {
        var opciones = this.nextElementSibling;
        opciones.classList.toggle('opciones-ocultas');
      });
    });
  });
  
  
  document.addEventListener("DOMContentLoaded", function() {
    var filtro = document.getElementById('filtro');
    var reservasTabla = document.getElementById('reservas');
  
    filtro.addEventListener('input', function() {
        var textoFiltro = filtro.value.toLowerCase();
        var filas = reservasTabla.getElementsByTagName('tbody')[0].getElementsByTagName('tr');
  
        for (var i = 0; i < filas.length; i++) {
            var celdas = filas[i].getElementsByTagName('td');
            var coincide = false;
  
            for (var j = 0; j < celdas.length; j++) {
                if (celdas[j].textContent.toLowerCase().indexOf(textoFiltro) > -1) {
                    coincide = true;
                    break;
                }
            }
  
            filas[i].style.display = coincide ? '' : 'none';
        }
    });
  });
  
    
  