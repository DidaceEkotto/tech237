<template>
  <div class="container py-4">
    <!-- HOME SKELETON -->
    <template v-if="variant === 'home'">
      <!-- Quick access pills skeleton -->
      <div class="d-flex gap-2 mb-4 overflow-hidden">
        <div v-for="i in 6" :key="i" class="jv-skeleton rounded-pill" style="width: 130px; height: 32px; flex-shrink: 0;"></div>
      </div>

      <!-- Hero 16:9 skeleton -->
      <div class="jv-skeleton w-100 mb-4" style="height: 400px; border-radius: 12px;"></div>

      <!-- 4-column news carousel skeleton -->
      <div class="row g-3 mb-5">
        <div v-for="i in 4" :key="i" class="col-md-3 col-6">
          <div class="jv-card p-2">
            <div class="jv-skeleton w-100 mb-2" style="height: 130px;"></div>
            <div class="jv-skeleton w-50 mb-2" style="height: 12px;"></div>
            <div class="jv-skeleton w-100 mb-1" style="height: 16px;"></div>
            <div class="jv-skeleton w-75" style="height: 16px;"></div>
          </div>
        </div>
      </div>

      <!-- Main 2-col + sidebar skeleton -->
      <div class="row g-4">
        <div class="col-lg-8">
          <div class="jv-skeleton w-100 mb-3" style="height: 300px; border-radius: 12px;"></div>
          <div class="row g-3">
            <div v-for="i in 4" :key="i" class="col-md-6">
              <div class="jv-card p-2">
                <div class="jv-skeleton w-100 mb-2" style="height: 140px;"></div>
                <div class="jv-skeleton w-75 mb-1" style="height: 16px;"></div>
                <div class="jv-skeleton w-50" style="height: 12px;"></div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="jv-skeleton w-100 mb-3" style="height: 240px; border-radius: 12px;"></div>
          <div class="jv-skeleton w-100" style="height: 180px; border-radius: 12px;"></div>
        </div>
      </div>
    </template>

    <!-- DETAIL SKELETON -->
    <template v-else-if="variant === 'detail'">
      <div class="row g-4">
        <div class="col-lg-8">
          <div class="jv-skeleton w-25 mb-3" style="height: 20px;"></div>
          <div class="jv-skeleton w-100 mb-2" style="height: 36px;"></div>
          <div class="jv-skeleton w-75 mb-4" style="height: 36px;"></div>
          <div class="jv-skeleton w-100 mb-4" style="height: 360px; border-radius: 12px;"></div>
          <div v-for="i in 6" :key="i" class="jv-skeleton w-100 mb-2" style="height: 16px;"></div>
          <div class="jv-skeleton w-50 mb-4" style="height: 16px;"></div>
        </div>
        <div class="col-lg-4">
          <div class="jv-skeleton w-100 mb-3" style="height: 220px; border-radius: 12px;"></div>
          <div class="jv-skeleton w-100" style="height: 220px; border-radius: 12px;"></div>
        </div>
      </div>
    </template>

    <!-- LIST / FORUM SKELETON -->
    <template v-else>
      <div class="jv-skeleton w-50 mb-4" style="height: 34px;"></div>
      <div class="row g-3">
        <div v-for="i in 6" :key="i" class="col-md-4">
          <div class="jv-card p-3">
            <div class="jv-skeleton w-100 mb-3" style="height: 160px;"></div>
            <div class="jv-skeleton w-25 mb-2" style="height: 14px;"></div>
            <div class="jv-skeleton w-100 mb-1" style="height: 18px;"></div>
            <div class="jv-skeleton w-75" style="height: 18px;"></div>
          </div>
        </div>
      </div>
    </template>
  </div>
</template>

<script setup>
defineProps({
  variant: {
    type: String,
    default: 'list',
  },
});
</script>
