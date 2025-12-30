<template>
    <div class="d-flex flex-column align-items-center justify-content-center vh-100 text-center bg-dark text-white">
        <!-- BEGIN: Error Page -->
        <div class="container">
            <div class="row">
                <div class="col-lg-6 offset-lg-3">
                    <h1 class="display-1 fw-bold">404</h1>
                    <h2 class="fw-semibold mt-3">
                        Oops. This page has gone missing.
                    </h2>
                    <p class="fs-5 mt-3">
                        You may have mistyped the address or the page may have moved.
                    </p>
                    <router-link :to="{ name: 'dashboard' }" class="btn btn-outline-light mt-4">
                        Back to Home
                    </router-link>
                </div>
            </div>
        </div>
        <!-- END: Error Page -->
    </div>
</template>
