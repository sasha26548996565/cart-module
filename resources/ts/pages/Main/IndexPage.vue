<script setup lang="ts">
import DefaultLayout from '@/layouts/DefaultLayout/DefaultLayout.vue'
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table'
import { Card, CardContent, CardHeader } from '@/components/ui/card'
import { Collapsible, CollapsibleContent, CollapsibleTrigger } from '@/components/ui/collapsible'
import VueJsonPretty from 'vue-json-pretty'
import 'vue-json-pretty/lib/styles.css'
import { Badge } from '@/components/ui/badge'
import { usePoll } from '@inertiajs/vue3'

usePoll(500)

defineProps({
  incomingRequests: { type: Array, required: true },
})

const getStatusColor = (status: number): string => {
  if (status >= 200 && status < 300) return 'bg-green-100 text-green-700 border-green-500'
  if (status >= 400 && status < 500) return 'bg-orange-100 text-orange-700 border-orange-500'
  if (status >= 500) return 'bg-red-100 text-red-700 border-red-500'
  return 'bg-gray-100 text-gray-700 border-gray-500'
}
</script>

<template>
  <DefaultLayout class="pt-8">
    <Card>
      <CardHeader>
        <h1 class="text-xl">Входящие запросы</h1>
      </CardHeader>
      <CardContent>
        <Table v-if="incomingRequests?.length > 0">
          <TableHeader>
            <TableRow>
              <TableHead>Method</TableHead>
              <TableHead>Status</TableHead>
              <TableHead>Endpoint</TableHead>
              <TableHead class="text-right">Date</TableHead>
            </TableRow>
          </TableHeader>
          <TableBody>
            <Collapsible as-child v-for="request in incomingRequests" :key="request.id">
              <template v-slot="{ open }">
                <CollapsibleTrigger as-child>
                  <TableRow class="cursor-pointer">
                    <TableCell>
                      <Badge>
                        {{ request.method }}
                      </Badge>
                    </TableCell>
                    <TableCell>
                      <Badge :class="getStatusColor(request.status)">
                        {{ request.status }}
                      </Badge>
                    </TableCell>
                    <TableCell>{{ request.endpoint }}</TableCell>
                    <TableCell class="text-right">{{request.created_at}}</TableCell>
                  </TableRow>
                </CollapsibleTrigger>
                <CollapsibleContent as-child>
                  <TableRow v-if="open">
                      <TableCell colspan="4" class="border-t bg-gray-100 p-4 space-y-4">
                          <Card>
                              <CardHeader>
                                  <p class="font-semibold text-lg">Response</p>
                              </CardHeader>
                              <CardContent>
                                  <VueJsonPretty :data="JSON.parse(request.response_data)" :deep="2" class="text-sm" />
                              </CardContent>
                          </Card>

                          <Card>
                              <CardHeader>
                                  <p class="font-semibold text-lg">Request</p>
                              </CardHeader>
                              <CardContent>
                                  <VueJsonPretty :data="request.request_data" :deep="2" class="text-sm" />
                              </CardContent>
                          </Card>
                      </TableCell>

                  </TableRow>
                </CollapsibleContent>
              </template>
            </Collapsible>
          </TableBody>
        </Table>
        <p v-else class="text-sm text-muted-foreground">пока ничего нет ...</p>
      </CardContent>
    </Card>
  </DefaultLayout>
</template>
