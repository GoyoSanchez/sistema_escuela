<footer class="py-4 mt-auto">
    <div class="d-flex justify-content-around small">
        <div class="text-muted">Copyright &copy; Escuela Fidelia de Araque</div>
        <a href="#">Política de Privacidad</a>
        <a href="#">Términos y Condiciones</a>
    </div>
</footer>

<script src="{{ asset('js/jquery-3.7.1.min.js') }}"></script>
<script src="{{ asset('js/sweetalert2.all.min.js') }}"></script>
<script src="{{ asset('js/bootstrap.js') }}"></script>
<script src="{{ asset('js/scripts.js') }}"></script>

@isset($scripts)
    {{ $scripts }}
@endisset

</body>
</html>