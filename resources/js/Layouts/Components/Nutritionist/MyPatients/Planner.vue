<script setup lang="ts">
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardFooter, CardHeader, CardTitle } from '@/components/ui/card';
import Checkbox from '@/components/ui/checkbox/Checkbox.vue';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import { Tooltip, TooltipContent, TooltipProvider, TooltipTrigger } from '@/components/ui/tooltip';
import { Info, Plus } from 'lucide-vue-next';
import { computed, ref } from 'vue';

const tasks = ref<{ id: number; done: boolean; task: string; patient: string; due: string; priority: string }[]>([]);

const completedCount = computed(() => tasks.value.filter((t) => t.done).length);
const totalCount = computed(() => tasks.value.length);
</script>

<template>
    <Card class="w-full">
        <CardHeader class="flex flex-row items-center justify-between">
            <div>
                <div class="flex items-center gap-2">
                    <CardTitle>Seu Planner</CardTitle>
                    <TooltipProvider>
                        <Tooltip>
                            <TooltipTrigger>
                                <Info class="h-4 w-4 text-tinta-2" />
                            </TooltipTrigger>
                            <TooltipContent>
                                <p>Suas tarefas pendentes da semana.</p>
                            </TooltipContent>
                        </Tooltip>
                    </TooltipProvider>
                </div>
                <CardDescription> Tarefas relacionadas aos seus pacientes. </CardDescription>
            </div>
            <Button variant="outline" size="sm">
                <Plus class="mr-2 h-4 w-4" />
                Adicionar Tarefa
            </Button>
        </CardHeader>

        <CardContent>
            <Table>
                <TableHeader>
                    <TableRow>
                        <TableHead class="w-[50px]">Feito</TableHead>
                        <TableHead>Tarefa</TableHead>
                        <TableHead class="w-[100px]">Prazo</TableHead>
                        <TableHead class="w-[100px]">Prioridade</TableHead>
                    </TableRow>
                </TableHeader>

                <TableBody>
                    <TableRow v-if="tasks.length === 0">
                        <TableCell colspan="4" class="text-center text-tinta-2"> Nenhuma tarefa pendente! </TableCell>
                    </TableRow>

                    <TableRow v-for="task in tasks" :key="task.id" :class="task.done ? 'bg-fundo' : ''">
                        <TableCell>
                            <Checkbox :checked="task.done" />
                        </TableCell>

                        <TableCell>
                            <div class="font-medium" :class="task.done ? 'text-tinta-2 line-through' : 'text-tinta'">
                                {{ task.task }}
                            </div>
                            <div class="text-sm" :class="task.done ? 'text-tinta-2 line-through' : 'text-tinta-2'">Paciente: {{ task.patient }}</div>
                        </TableCell>

                        <TableCell class="text-sm" :class="task.done ? 'text-tinta-2 line-through' : 'text-tinta-2'">
                            {{ task.due }}
                        </TableCell>

                        <TableCell>
                            <Badge :variant="task.priority === 'Alta' ? 'destructive' : 'outline'">
                                {{ task.priority }}
                            </Badge>
                        </TableCell>
                    </TableRow>
                </TableBody>
            </Table>
        </CardContent>

        <CardFooter>
            <p class="text-sm text-tinta-2">{{ completedCount }} de {{ totalCount }} tarefas concluídas.</p>
        </CardFooter>
    </Card>
</template>
