<template>
    <svg
      width="20px"
      height="20px"
      viewBox="0 0 24 24"
      xmlns="http://www.w3.org/2000/svg"
      :style="{ transform: isUp ? 'rotate(0)' : 'rotate(180deg)' }"
      class="arrow-icon"
    >
      <g fill="currentColor">
        <path
          d="M13.748109,5.5 L21.3019242,5.50051747 L21.4021456,5.51444244 L21.4021456,5.51444244 L21.5009898,5.54204665 ..."
        />
      </g>
    </svg>
  </template>

  <script>
  export default {
    props: {
      isUp: {
        type: Boolean,
        default: true,
      },
    },
  };
  </script>

  <style scoped>
  .arrow-icon {
    vertical-align: middle;
  }
  </style>
