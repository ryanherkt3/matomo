<!--
  Matomo - free/libre analytics platform

  @link    https://matomo.org
  @license https://www.gnu.org/licenses/gpl-3.0.html GPL v3 or later
-->

<template>
  <div class="quick-stats-modal">
    <div class="modal-mask" v-if="showModal">
      <div class="modal-wrapper">
        <div class="modal-container">
          <div v-if="dataReqStatus === 'pending'"><ActivityIndicator :loading="true"/></div>
          <div class="modal-header">
            <h2>Live visitor data (last 120 minutes) for {{ currentSite }}</h2>
            <div v-if="dataReqStatus === 'failed'">
              <Alert severity="danger">
                <strong>Error!</strong> Visitor data failed to load, try again later.
              </Alert>
            </div>
          </div>

          <div class="modal-body" v-if="dataReqStatus === 'success'">
            <div v-for="item in visitorData" :key="item.value.itemName" class="data-metric">
              <span :class=[item.value.iconClass]></span>
              <div class="name-and-total">
                <strong>{{ item.value.itemName }}</strong>
                <strong>{{ item.value.total }}</strong>
              </div>
            </div>
          </div>

          <div class="modal-footer">
            <button class="btn" @click="showHideModal">Close</button>
          </div>
        </div>
      </div>
    </div>
    <button class="btn" @click="showHideModal">View Quick Stats</button>
  </div>
</template>

<style lang="less" scoped>
  .quick-stats-modal {
    display: flex;
    justify-content: center;

    .modal-mask {
        position: fixed;
        z-index: 9998;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        display: table;
        transition: opacity 0.3s ease;

        .modal-wrapper {
          display: table-cell;
          vertical-align: middle;

          .modal-container {
            width: 70%;
            height: fit-content;
            margin: 0px auto;
            display: flex;
            flex-direction: column;
            gap: 24px;
            padding: 0 16px 16px;
            background-color: #fff;
            border-radius: 16px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.33);
            transition: all 0.3s ease;
            font-family: Helvetica, Arial, sans-serif;
            font-size: 18px;
            line-height: 24px;

            .modal-header,
            .modal-body {
              display: flex;
              flex-direction: column;
              gap: 24px;
            }

            .modal-body .data-metric {
              display: flex;
              flex-direction: row;
              gap: 16px;
              align-items: center;
              background-color: rgba(180, 180, 180, 0.5);
              border-radius: 8px;
              height: 60px;
              padding: 12px;

              &:hover {
                background-color: rgba(180, 180, 180, 0.7);
                cursor: pointer;
              }

              .name-and-total {
                display: flex;
                flex-direction: row;
                gap: 16px;
                justify-content: space-between;
                align-items: center;
                flex: 1;
              }
            }

            .modal-header h2 {
              text-align: center;
            }

            .modal-footer {
              display: flex;
              justify-content: center;
            }
          }
        }
      }
  }
</style>

<script lang="ts">
import { defineComponent, ref } from 'vue';
import { ActivityIndicator, Alert } from 'CoreHome';

interface QuickStatItem {
  iconClass: string;
  itemName: string;
  total: string;
}

type DataRequestStatus = 'pending' | 'success' | 'failed';

export default defineComponent({
  components: {
    ActivityIndicator,
    Alert,
  },
  setup() {
    const dataReqStatus = ref<DataRequestStatus>('pending');
    const currentSite = ref<string>('site ID 1');
    const showModal = ref<boolean>(false);
    const visits = ref<QuickStatItem>({ iconClass: 'icon-users', itemName: 'Total visits', total: '0' });
    const actions = ref<QuickStatItem>({ iconClass: 'icon-funnel', itemName: 'Total actions', total: '0' });
    const visitors = ref<QuickStatItem>({ iconClass: 'icon-user', itemName: 'Number of visitors', total: '0' });
    const visitsConverted = ref<QuickStatItem>({ iconClass: 'icon-dollar-sign', itemName: 'Visits converted', total: '0' });
    const visitorData = ref<Array<QuickStatItem>>([visits, actions, visitors, visitsConverted]);

    const showHideModal = async () => {
      if (showModal.value) {
        showModal.value = false;
      } else {
        // Get the visitor data
        let response = await fetch('https://matomo.ddev.site/index.php?module=API&method=Live.getCounters&idSite=1&lastMinutes=120&format=json');
        dataReqStatus.value = response.ok ? 'success' : 'failed';

        if (dataReqStatus.value === 'success') {
          let data = await response.json();
          visits.value.total = data[0].visits;
          actions.value.total = data[0].actions;
          visitors.value.total = data[0].visitors;
          visitsConverted.value.total = data[0].visitsConverted;

          // Get the website name if able
          response = await fetch('https://matomo.ddev.site/index.php?module=API&method=SitesManager.getSiteFromId&idSite=1&format=json');
          if (response.ok) {
            data = await response.json();
            currentSite.value = data.main_url;
          } else {
            currentSite.value = 'site ID 1';
          }
        }

        showModal.value = true;
      }
    };

    return {
      dataReqStatus,
      currentSite,
      showModal,
      visitorData,
      showHideModal,
    };
  },
});
</script>
