<template>
    <div :id="tableId" :class="`col-md-${width}`" class=" page-break-before full-in-print">
        <div class="card mini-chart-item latest-subscriptions">
            <div class="card-body">
                <div class="top_sub_head">
                    <h3 class="mb-4">{{ title }}</h3>
                    <!-- <a v-if="moreLink" :href="moreLink" class="more-arrow no-print">
                        عرض المزيد
                        <i class="icon-arrow-left-2"></i>
                    </a> -->
                </div>

                <div v-if="tableData.length" class="table-responsive">
                    <table class="table table-bordered table-hover mb-0">
                        <thead>
                            <tr>
                                <th v-for="header in tableHeaders" :key="header">{{ header }}</th>
                                <th v-if="showAction" class="no-print">الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(row, rowIndex) in tableData" :key="rowIndex">
                                <template v-for="(value, key) in row">
                                    <td v-if="key !== 'rowActions' && isImage(value)">
                                        <img :src="value.value" class="user-image-circle mini with-shadow" />
                                    </td>
                                    <td v-else-if="key !== 'rowActions'" v-html="value"></td>
                                    <td v-else class="text-center no-print">
                                        <div class="itemOptions">
                                            <div class="dropdown">
                                                <a href="javascript:void(0)" class="dropdown-toggle arrow-none"
                                                    @click="toggleDropdown(rowIndex)">
                                                    <i class="mdi mdi-dots-horizontal m-0 text-muted h3"></i>
                                                </a>
                                                <div v-if="isDropdownOpen(rowIndex)"
                                                    class="dropdown-menu dropdown-menu-right">
                                                    <a v-for="action in value" :key="action.url" :href="action.url"
                                                        class="dropdown-item action-icon">
                                                        <i :class="action.icon"></i>
                                                        {{ action.label }}
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </template>
                            </tr>
                        </tbody>
                    </table>

                    <div v-if="hasMorePages" class="text-center py-4" :class="{ loading: isLoading }">
                        <!-- <div ></div> -->
                        <Loader position="relative" />
                    </div>
                </div>

                <div v-else class="col-md-12 note note-info">
                    <div class="alert-danger custom">
                        <span class="fi-rr-info ml-2"></span>
                        <!-- {{__('No Information Available')}} -->
                        {{ $t('No Information Available') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>

import Loader from "@/components/shared/Loader.vue";

export default {
    props: {
        width: { type: Number, required: false, default: 12 },
        tableId: { type: String, required: true },
        title: { type: String, required: true },
        moreLink: { type: String, default: null },
        tableHeaders: { type: Array, required: true },
        tableData: { type: Array, required: true },
        hasMorePages: { type: Boolean, default: false },
        showAction: { type: Boolean, default: true },
    },
    components: {
        Loader,
    },
    emits: ['load-more'],
    data() {
        return {
            isLoading: false,
            activeDropdowns: [],
        };
    },
    methods: {
        isImage(value) {
            return typeof value === "object" && value.type === "image";
        },
        toggleDropdown(index) {
            if (this.activeDropdowns.includes(index)) {
                this.activeDropdowns = this.activeDropdowns.filter((i) => i !== index);
            } else {
                this.activeDropdowns.push(index);
            }
        },
        isDropdownOpen(index) {
            return this.activeDropdowns.includes(index);
        },
        loadMore() {

            if (this.isLoading || !this.hasMorePages) return;
            this.isLoading = true;
            // Simulating an API call for demonstration
            // setTimeout(() => {
                // Fetch new data here
                this.$emit("load-more");
                this.isLoading = false;
            // }, 1000);
        },
        onScroll(event) {
            const container = event.target;
            const { scrollTop, scrollHeight, clientHeight } = container;

            if (scrollTop + clientHeight >= scrollHeight - 10) {
                this.loadMore();
            }
        },
    },
    mounted() {
        const container = this.$el.querySelector(".latest-subscriptions");
        if (container) {
            container.addEventListener("scroll", this.onScroll);
        }
    },
    beforeUnmount() {
        const container = this.$el.querySelector(".latest-subscriptions");
        if (container) {
            container.removeEventListener("scroll", this.onScroll);
        }
    },
};
</script>

<style scoped>
.loading {
    color: #999;
}

.user-image-circle {
    border-radius: 50%;
}
</style>
