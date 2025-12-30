<template>
    <div class="col-md-12 page-break-after" :id="chartId">
      <div class="card mini-chart-item">
        <div class="card-body pt-0 pb-0">
          <Loader v-if="loading" />

          <div v-else class="card-body">
            <div class="top_sub_head d-flex align-items-center justify-content-between">
              <h3 class="mb-4">{{ title }}</h3>
            </div>

            <div  class="tables_rows half_table">
              <div class="table_card transparent">
                <div
                  v-for="(item, index) in tableData"
                  :key="index"
                  class="table-card-item"
                >
                  <div class="table-item-title">
                    <i :class="item.icon" class="ml-2"></i>
                    {{ item.title }}
                  </div>
                  <div class="table-item-content">
                    <span
                      v-if="item.type"
                      :class="[
                        item.type === 'minus' ? 'down-percent' : '',
                        item.type === 'plus' ? 'up-percent' : '',
                        'total-percent',
                      ]"
                    >
                      <span :class="item.type === 'plus' ? 'up-percent-main' : ''">
                        {{ item.value }} <i class="icon-currency-sar"></i>
                      </span>
                      <span v-if="item.type == 'minus'"> - </span>
                      <span
                        v-if="item.percent"
                        :class="[
                          item.percent <= 0 ? 'down-percent' : 'up-percent',
                          'percent',
                        ]"
                      >
                        <span style="direction: ltr;">%{{ item.percent }}</span>
                        <span>
                          <ArrowIcon :isUp="item.percent > 0" />
                        </span>
                      </span>
                    </span>
                  </div>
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
  import ArrowIcon from "@/components/shared/ArrowIcon.vue";

  export default {
    components: {
      Loader,
      ArrowIcon,
    },
    props: {
      chartId: {
        type: String,
        required: true,
      },
      title: {
        type: String,
        default: "الملخص",
      },
      tableData: {
        type: Array,
        default: () => [],
      },
      loading: {
        type: Boolean,
        default: false,
      },
    },
    methods: {
      formatValue(value) {
        return parseFloat(value).toFixed(2);
      },
    },
  };
  </script>

