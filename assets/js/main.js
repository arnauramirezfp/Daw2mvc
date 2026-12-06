class AdministrarVistas{

    constructor(){
        this.enlaces = null;
        this.secciones = null;
        this.vista = null;
        this.productos = null;
    }

    inicializar(){

        fetch("http://localhost:8000/?controller=home&action=api&funcion=todos")
        .then(response => response.json())
        .then(data => console.log(data))
        .catch(error => console.error(error));

        this.enlaces = document.querySelectorAll("a");
        this.secciones = document.querySelectorAll("section");


        this.enlaces.forEach(e => {
            e.addEventListener("click", ()=>{
                
                this.vista = e.dataset.view;

                this.secciones.forEach(s =>{

                    if (s.dataset.view == this.vista) {
                        
                        s.hidden = false;

                    }else{

                        s.hidden = true;

                    }

                });
            });

        });
    }
}

let admin = new AdministrarVistas();
admin.inicializar();

class Productos{
    constructor(id, nombre, precio){
        this.id = id;
        this.nombre = nombre;
        this.precio = precio;
    }


}