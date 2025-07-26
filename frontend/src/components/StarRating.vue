<template>
  <div class="flex items-center space-x-1">
    <span 
      v-for="star in 5" 
      :key="star" 
      :class="[
        'transition-colors',
        star <= rating ? 'text-yellow-400' : 'text-gray-300',
        interactive ? 'cursor-pointer hover:text-yellow-300' : ''
      ]"
      @click="interactive && $emit('update:rating', star)"
    >
      ★
    </span>
  </div>
</template>

<script setup>
defineProps({
  rating: {
    type: Number,
    required: true
  },
  interactive: {
    type: Boolean,
    default: false
  }
})

defineEmits(['update:rating'])
</script> 