<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import { CalendarDays } from 'lucide-vue-next';
import { index } from '@/routes/jadwal';
import type { Gereja, Jadwal, Pendeta } from '@/types/models';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: '/dashboard' },
            { title: 'Jadwal Ibadah', href: index() },
            { title: 'Edit Jadwal', href: '#' },
        ],
    },
});

const props = defineProps<{
    jadwal: Pick<Jadwal, 'id' | 'nama_ibadah' | 'tanggal' | 'jam' | 'nama_imam' | 'keterangan' | 'gereja_id' | 'pendeta_id'>;
    gerejas: Pick<Gereja, 'id' | 'nama_gereja'>[];
    pendetas: Pick<Pendeta, 'id' | 'nama_pendeta'>[];
}>();

const form = useForm({
    nama_ibadah: props.jadwal.nama_ibadah,
    tanggal: props.jadwal.tanggal,
    jam: props.jadwal.jam,
    nama_imam: props.jadwal.nama_imam ?? '',
    keterangan: props.jadwal.keterangan ?? '',
    gereja_id: props.jadwal.gereja_id as unknown as number,
    pendeta_id: props.jadwal.pendeta_id as unknown as number,
});

function submit() {
    form.put(`/jadwal/${props.jadwal.id}`);
}
</script>

<template>
    <Head title="Edit Jadwal" />

    <div class="flex flex-col gap-6 p-6">
        <!-- Header -->
        <div class="flex items-center gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-primary/10">
                <CalendarDays class="h-5 w-5 text-primary" />
            </div>
            <div>
                <h1 class="text-2xl font-bold tracking-tight">Edit Jadwal Ibadah</h1>
                <p class="text-sm text-muted-foreground">Perbarui informasi jadwal ibadah</p>
            </div>
        </div>

        <!-- Form -->
        <div class="max-w-2xl rounded-xl border bg-card p-6 shadow-sm">
            <form class="space-y-5" @submit.prevent="submit">
                <!-- Nama Ibadah -->
                <div class="grid gap-2">
                    <Label for="nama_ibadah">Nama Ibadah <span class="text-destructive">*</span></Label>
                    <Input
                        id="nama_ibadah"
                        v-model="form.nama_ibadah"
                        placeholder="Contoh: Ibadah Minggu Pagi"
                        :class="{ 'border-destructive': form.errors.nama_ibadah }"
                    />
                    <InputError :message="form.errors.nama_ibadah" />
                </div>

                <!-- Tanggal & Jam -->
                <div class="grid grid-cols-2 gap-4">
                    <div class="grid gap-2">
                        <Label for="tanggal">Tanggal <span class="text-destructive">*</span></Label>
                        <Input
                            id="tanggal"
                            type="date"
                            v-model="form.tanggal"
                            :class="{ 'border-destructive': form.errors.tanggal }"
                        />
                        <InputError :message="form.errors.tanggal" />
                    </div>
                    <div class="grid gap-2">
                        <Label for="jam">Jam <span class="text-destructive">*</span></Label>
                        <Input
                            id="jam"
                            type="time"
                            v-model="form.jam"
                            :class="{ 'border-destructive': form.errors.jam }"
                        />
                        <InputError :message="form.errors.jam" />
                    </div>
                </div>

                <!-- Gereja -->
                <div class="grid gap-2">
                    <Label for="gereja_id">Gereja <span class="text-destructive">*</span></Label>
                    <Select v-model="form.gereja_id">
                        <SelectTrigger :class="{ 'border-destructive': form.errors.gereja_id }">
                            <SelectValue placeholder="Pilih gereja..." />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem
                                v-for="gereja in gerejas"
                                :key="gereja.id"
                                :value="gereja.id"
                            >
                                {{ gereja.nama_gereja }}
                            </SelectItem>
                        </SelectContent>
                    </Select>
                    <InputError :message="form.errors.gereja_id" />
                </div>

                <!-- Pendeta -->
                <div class="grid gap-2">
                    <Label for="pendeta_id">Pendeta <span class="text-destructive">*</span></Label>
                    <Select v-model="form.pendeta_id">
                        <SelectTrigger :class="{ 'border-destructive': form.errors.pendeta_id }">
                            <SelectValue placeholder="Pilih pendeta..." />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem
                                v-for="pendeta in pendetas"
                                :key="pendeta.id"
                                :value="pendeta.id"
                            >
                                {{ pendeta.nama_pendeta }}
                            </SelectItem>
                        </SelectContent>
                    </Select>
                    <InputError :message="form.errors.pendeta_id" />
                </div>

                <!-- Nama Imam -->
                <div class="grid gap-2">
                    <Label for="nama_imam">
                        Nama Imam
                        <span class="ml-1 text-xs text-muted-foreground">(opsional)</span>
                    </Label>
                    <Input
                        id="nama_imam"
                        v-model="form.nama_imam"
                        placeholder="Nama imam jika ada"
                    />
                    <InputError :message="form.errors.nama_imam" />
                </div>

                <!-- Keterangan -->
                <div class="grid gap-2">
                    <Label for="keterangan">
                        Keterangan
                        <span class="ml-1 text-xs text-muted-foreground">(opsional)</span>
                    </Label>
                    <textarea
                        id="keterangan"
                        v-model="form.keterangan"
                        rows="3"
                        placeholder="Catatan tambahan..."
                        class="flex min-h-[80px] w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
                    />
                    <InputError :message="form.errors.keterangan" />
                </div>

                <!-- Buttons -->
                <div class="flex gap-3 pt-2">
                    <Button type="submit" :disabled="form.processing">
                        {{ form.processing ? 'Menyimpan...' : 'Perbarui Jadwal' }}
                    </Button>
                    <a :href="index()">
                        <Button type="button" variant="outline">Batal</Button>
                    </a>
                </div>
            </form>
        </div>
    </div>
</template>
