
<script>
    $(document).ready(function(){

        const darkBtn = document.querySelector("#darkModeToggle");

        darkBtn.addEventListener("click", darkModeToggle);

        function darkModeToggle()
        {
            console.log(window.axios);

            window.axios.post('{{ route('app.toggle-mode') }}',{
                _token :  $('meta[name="csrf-token"]').attr('content')
            }).then(response => {
                if (response.data.dark_mode_enabled_flag) {
                    $('body').addClass('dark-theme');
                }else{
                    $('body').removeClass('dark-theme');
                }
            })
            .catch(error => {
                console.log(error);
            });
    }
});




</script>
