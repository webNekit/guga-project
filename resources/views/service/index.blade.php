<x-layout.app title="Запись на сервис — HAVAL">
    @include('pages._layout-section', ['title' => 'Сервис HAVAL', 'subtitle' => 'Запишитесь на техническое обслуживание.'])
    <section class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-section-gap max-w-xl mx-auto">
        <livewire:service-booking />
    </section>
</x-layout.app>
