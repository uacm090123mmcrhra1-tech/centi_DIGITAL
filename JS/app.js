document.addEventListener('DOMContentLoaded',()=>{
  document.querySelectorAll('form.formulario').forEach(form=>form.addEventListener('submit',e=>{
    if(!form.checkValidity()){e.preventDefault();form.reportValidity();return;}
    if(form.id==='form-reporte'&&!confirm('¿Confirmas que deseas enviar este reporte?')) e.preventDefault();
    const files=form.querySelector('input[type=file]');
    if(files&&files.files.length>5){e.preventDefault();alert('Puedes adjuntar como máximo 5 imágenes.');return;}
    if(files){for(const file of files.files){if(file.size>5*1024*1024){e.preventDefault();alert('Cada imagen debe pesar máximo 5 MB.');return;}}}
  }));
  const registro=document.querySelector('form[action="guardar_registro.php"]');
  if(registro)registro.addEventListener('submit',e=>{const a=registro.querySelector('[name="contrasena"]'),b=registro.querySelector('[name="confirmar"]');if(a.value!==b.value){e.preventDefault();alert('Las contraseñas no coinciden.');b.focus();}});
  const fecha=document.querySelector('input[name="fecha_situacion"]');if(fecha)fecha.max=new Date().toISOString().split('T')[0];
});
