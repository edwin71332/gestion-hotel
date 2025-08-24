function validateForm() {
  // Obtener todos los checkboxes de habitaciones
  var checkboxes = document.querySelectorAll('input[name="habitaciones[]"]');
  var checked = Array.from(checkboxes).some(checkbox => checkbox.checked);

  // Si no hay ninguna habitación seleccionada, mostrar un mensaje de alerta y evitar el envío del formulario
  if (!checked) {
      alert('Debes seleccionar al menos una habitación.');
      return false; // Evitar el envío del formulario
  }
  return true; // Permitir el envío del formulario
}