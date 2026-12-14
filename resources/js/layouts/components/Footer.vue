<template>
  <div class="h-100 d-flex align-center justify-md-space-between justify-center">
    <!-- 👉 Footer: left content -->
    <span class="d-flex align-center text-medium-emphasis">
      &copy;
      {{ new Date().getFullYear() }}
      Made With
      <VIcon
        icon="tabler-heart-filled"
        color="error"
        size="1.25rem"
        class="mx-1"
      />
      By Mawena
    </span>
    <!-- 👉 Footer: right content -->
    <span class="d-flex flex-wrap justify-center gap-x-4 text-caption">
      <a href="/mentions-legales" class="text-medium-emphasis">Mentions légales</a>
      <a href="/confidentialite" class="text-medium-emphasis">Confidentialité</a>
      <a href="/cgu" class="text-medium-emphasis">CGU</a>
    </span>
  </div>
</template>
