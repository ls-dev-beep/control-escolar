@props([
    'headers' => [],
    'caption' => null,
])

<div {{ $attributes->merge(['class' => 'w-full overflow-x-auto']) }}>
    <table class="w-full border-collapse text-left">
        @if($caption)
            <caption class="sr-only">{{ $caption }}</caption>
        @endif

        <thead>
            <tr class="border-b border-mid">
                @foreach($headers as $header)
                    <th scope="col" class="pb-4 pr-4 text-[12.5px] font-medium uppercase tracking-wider text-mid last:pr-0">
                        {{ $header }}
                    </th>
                @endforeach
            </tr>
        </thead>

        <tbody>
            {{ $slot }}
        </tbody>
    </table>
</div>
