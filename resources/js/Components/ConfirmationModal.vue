<template>
  <div v-if="show" class="fixed inset-0 z-50 overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4 text-center">
      <div class="fixed inset-0 bg-black opacity-50" @click="$emit('cancel')"></div>

      <div class="relative bg-gray-900 rounded-lg max-w-md w-full mx-auto shadow-xl overflow-hidden border border-gray-700 text-white">
        <div class="p-6">
          <h3 class="text-lg font-medium text-white mb-3">{{ title }}</h3>
          <p class="text-gray-400">{{ message }}</p>

          <div class="mt-6 flex justify-end gap-3">
            <button
                type="button"
                class="px-4 py-2 bg-gray-800 border border-gray-700 rounded-md text-gray-300 hover:bg-gray-700"
                @click="$emit('cancel')"
            >
              Cancel
            </button>
            <button
                type="button"
                class="px-4 py-2 bg-red-700 text-white rounded-md hover:bg-red-800"
                @click="$emit('confirm')"
            >
              Confirm
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { defineProps, defineEmits } from 'vue';

defineProps({
  show: {
    type: Boolean,
    default: false
  },
  title: {
    type: String,
    default: 'Confirm Action'
  },
  message: {
    type: String,
    default: 'Are you sure you want to proceed with this action?'
  }
});

defineEmits(['confirm', 'cancel']);
</script>
