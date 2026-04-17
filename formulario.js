const formulario = document.getElementById("formulario")

if (formulario){
    formulario.addEventListener("submit", function(little_caesar){
        const nombre = document.getElementById("nombre").value.trim(); 
        const apellido = document.getElementById("apellido").value.trim();
        const email = document.getElementById("email").value.trim();
        const clave = document.getElementById("password").value.trim();
        
        if (nombre === "" && apellido === "" && email === "" && clave === ""){
            little_caesar.preventDefault();
            alert("Rellenar los campos");
            return false;
        } else{
            alert("Datos enviados correctamente");
            return true;
        }
    });
}