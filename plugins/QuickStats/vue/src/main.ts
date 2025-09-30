// Driver code to mount the modal to the section in the footer
import { createApp } from 'vue';
import QuickStatsModal from './QuickStatsModal/QuickStatsModal.vue';

function mountQuickStats() {
  const quickStatsDiv = document.getElementById('quickStats');

  if (!quickStatsDiv) return;

  createApp(QuickStatsModal).mount(quickStatsDiv);
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', mountQuickStats);
} else {
  mountQuickStats();
}
