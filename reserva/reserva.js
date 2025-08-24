$(document).ready(function() {
  $('#reservas').DataTable();
});

function validateDates() {
  var llegada = new Date(document.getElementById("fecha-llegada").value);
  var salida = new Date(document.getElementById("fecha-salida").value);
  var hoy = new Date();

  // Verificar si las fechas son válidas
  if (isNaN(llegada.getTime()) || isNaN(salida.getTime())) {
    alert("Por favor, ingresa fechas válidas.");
    return false;
  }

  // Verificar si la fecha de llegada ya pasó
  if (llegada < hoy) {
    alert("La fecha de llegada no puede ser anterior a la fecha actual.");
    return false;
  }

  if (salida < llegada) {
    alert("La fecha de salida no puede ser anterior a la fecha de llegada.");
    return false;
  }

  return true;
}

function toggleInput(checkbox, inputId) {
  var inputElement = document.getElementById(inputId);
  if (checkbox.checked) {
    inputElement.disabled = false;
  } else {
    inputElement.disabled = true;
    inputElement.value = '';  
  }
}
 
document.addEventListener('DOMContentLoaded', function() {
  var select = document.getElementById('servicios');

  select.addEventListener('click', function(event) {
    var clickedOption = event.target;

    // Check if clicked element is an option
    if (clickedOption.tagName === 'OPTION') {
      var isSelected = clickedOption.selected;

      // Toggle the selected state of the clicked option
      clickedOption.selected = !isSelected;
    }
  });
});
