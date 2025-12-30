<template>
    <div class="col-md-12">
      <div class="card mini-chart-item latest-subscriptions" style="min-height: auto;">
        <div class="card-body">
          <h3 class="mb-4">{{ $t('Customer Gender') }}</h3>

          <!-- Loader -->
          <Loader v-if="loading" />

          <!-- Gender Progress Chart -->
          <div v-else class="gendar-progress-chart-wrapper fade-in">
            <div class="progress gendarProgress">
              <div
                v-for="(data, index) in progressBars"
                :key="index"
                class="progress-bar"
                :class="data.class"
                :style="{ width: data.percentage + '%' }"
                :aria-valuenow="data.percentage"
                aria-valuemin="0"
                aria-valuemax="100"
              ></div>
            </div>
            <div class="progress_labels">
              <div
                v-for="(data, index) in labels"
                :key="index"
                class="label_item"
              >
                <span :class="['circle', data.class]"></span>
                <div class="text">
                  {{ data.label }} {{ data.count }}
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </template>

  <script>
  import Loader from "@/components/shared/Loader.vue";

  export default {
    components: {
      Loader,
    },
    props: {
      genderData: {
        type: Object,
        required: true,
      },
      loading: {
        type: Boolean,
        default: false,
      },
    },
    computed: {
      progressBars() {
        return [
          {
            class: "mens",
            percentage: this.genderData[0]?.percentage || 0,
          },
          {
            class: "womans",
            percentage: this.genderData[1]?.percentage || 0,
          },
          {
            class: "others",
            percentage: this.genderData[2]?.percentage || 0,
          },
        ];
      },
      labels() {
        return [
          {
            class: "mens",
            label: "رجال",
            count: this.genderData[0]?.count || 0,
          },
          {
            class: "womans",
            label: "نساء",
            count: this.genderData[1]?.count || 0,
          },
          {
            class: "others",
            label: "غير معروف",
            count: this.genderData[2]?.count || 0,
          },
        ];
      },
    },
  };
  </script>
