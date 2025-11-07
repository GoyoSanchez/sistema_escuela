<div id="layoutSidenav_content">  <!-- Div que contiene el contenido principal y el footer -->

        <div class="titulo-seccion d-flex justify-content-between align-items-center px-4 py-2">
            <h1>{{$titulo}}</h1>
            <div class="d-flex align-items-center">
                <a href="{{asset("/")}}">
                    <img src="{{asset("iconos/home-black.svg")}}" alt="home">
                </a>
                <p class="d-inline h5 m-0 espacios-inicio"> / {{$modulo}}</p>
            </div>
        </div>