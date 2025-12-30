<template>
    <body class="antialiased">
        <div class="flex justify-center items-center h-screen">
            <h1 class="text-3xl text-purple-200 font-bold">Laravel 11 sVite with vue CSS</h1>
        </div>
    </body>


    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-header">
                        <h3>Dashboard</h3>
                    </div>
                    <div class="card-body">
                        <p class="mb-0">
                            You are logged in as <b>test</b>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<script>


export default {
    name: "dashboard",
    data() {
        return {
        };
    },
    methods: {

    },
    mounted() {

      console.log('tset');


    },
};
</script>
