import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

let modalBorrar = document.getElementById('modal-borrar');
let formBorrar = document.getElementById('form-borrar');
let nombreBorrar = document.getElementById('nombre-borrar');
let botonesBorrar = document.querySelectorAll('.boton-borrar');

function abrirModalBorrar() {
	formBorrar.action = this.dataset.url;
	nombreBorrar.textContent = this.dataset.nombre;
	modalBorrar.showModal();
}

function cerrarModalBorrar() {
	modalBorrar.close();
}

function cerrarSiClickFuera(e) {
	if (e.target === modalBorrar) {
		cerrarModalBorrar();
	}
}

if (modalBorrar) {
	botonesBorrar.forEach(function (boton) {
		boton.addEventListener('click', abrirModalBorrar);
	});
	document.getElementById('cancelar-borrar').addEventListener('click', cerrarModalBorrar);
	modalBorrar.addEventListener('click', cerrarSiClickFuera);
}