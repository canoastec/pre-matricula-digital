<template>
  <div class="container-pmd">
    <h2 class="font-muli-20-primary mb-4">
      Protocolo de inscrição no SIEC
    </h2>
    <p>
      Informe o <strong>número do protocolo</strong> gerado no SIEC. Na etapa
      seguinte os dados do(a) aluno(a) virão preenchidos para você conferir.
    </p>
    <div class="row mt-5">
      <x-field
        v-model="protocolModel"
        container-class="col-12 col-md-8"
        label="Protocolo SIEC"
        name="siec_protocol"
        rules="required"
        type="TEXT"
        :errors="!!errors['siec_protocol']"
      />
    </div>
    <div v-if="errorMessage" class="text-danger mt-3">
      {{ errorMessage }}
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue';
import XField from '@/components/x-form/XField.vue';
import { getSiecSubscription } from '@/modules/preregistration/api/services/graphql/preregistration';
import type { SiecSubscription } from '@/modules/preregistration/types';

defineProps<{
  errors: Record<string, boolean>;
}>();

const emit = defineEmits<{
  (e: 'update:protocol', value: string): void;
  (e: 'loaded', value: SiecSubscription): void;
  (e: 'error', message: string): void;
}>();

const protocolModel = defineModel<string>('protocol', { default: '' });
const loading = ref(false);
const errorMessage = ref<string | null>(null);

const search = async (): Promise<boolean> => {
  errorMessage.value = null;
  const protocol = protocolModel.value.trim();

  if (!protocol) {
    errorMessage.value = 'Informe o protocolo.';
    emit('error', errorMessage.value);
    return false;
  }

  loading.value = true;

  try {
    const subscription = await getSiecSubscription(protocol);

    if (!subscription) {
      errorMessage.value =
        'Protocolo não encontrado. Verifique o número e tente novamente.';
      emit('error', errorMessage.value);
      return false;
    }

    emit('update:protocol', subscription.protocol);
    emit('loaded', subscription);
    return true;
  } catch {
    errorMessage.value = 'Não foi possível consultar o SIEC. Tente novamente.';
    emit('error', errorMessage.value);
    return false;
  } finally {
    loading.value = false;
  }
};

defineExpose({ search, loading });
</script>