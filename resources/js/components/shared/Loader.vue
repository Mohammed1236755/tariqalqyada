<template>
    <!-- <div class="loading-container">
      <div class="loader"></div>
    </div> -->
    <div class="loading-container">
      <!-- <div :style="`position: relative;`" class="has-spinner-link loading"></div> -->
     <div class="loader-dots"></div>
    </div>
  </template>

  <script>
  export default {
    name: "Loader",
    props: {
        position: { type: String, required: false, default: 'absolute' },
    },

  };
  </script>

  <style scoped>
  .loading-container {
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 100px;
  }

  .loader {
    border: 4px solid #f3f3f3;
    border-top: 4px solid #3498db;
    border-radius: 50%;
    width: 40px;
    height: 40px;
    animation: spin 1s linear infinite;
  }

  @keyframes spin {
    0% {
      transform: rotate(0deg);
    }
    100% {
      transform: rotate(360deg);
    }
  }
  
  </style>
