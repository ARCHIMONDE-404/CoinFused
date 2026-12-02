@props([
    'variant' => 'coin',
    'behavior' => 'interactive',
    'initialMood' => 'ready',
    'sleepAfter' => 0,
])

<div {{ $attributes->merge(['class' => 'cat-mascot-shell dashboard-cat-shell dashboard-cat-shell--' . $variant]) }}>
    @if ($variant === 'resting')
        <div class="dashboard-cat-speech">
            track, organize,<br>be in control!
            <span aria-hidden="true"></span>
        </div>
        <svg class="dashboard-cat-sparkle dashboard-cat-sparkle--small" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M12 2L14 10L22 12L14 14L12 22L10 14L2 12L10 10L12 2Z" />
        </svg>
        <svg class="dashboard-cat-sparkle dashboard-cat-sparkle--large" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M12 2L14 10L22 12L14 14L12 22L10 14L2 12L10 10L12 2Z" />
        </svg>
    @endif

    <div class="dashboard-cat-character">
        <svg
            class="cat-mascot dashboard-cat-svg cat-mascot--variant-{{ $variant }}"
            viewBox="0 0 220 230"
            role="button"
            aria-label="Coinfused cat mascot, currently {{ $initialMood }}"
            data-cat-mood="{{ $initialMood }}"
            data-cat-initial-mood="{{ $initialMood }}"
            data-cat-variant="{{ $variant }}"
            data-cat-behavior="{{ $behavior }}"
            data-cat-pose="sit"
            data-cat-walk-direction="right"
            data-cat-sleep-after="{{ $sleepAfter }}"
            tabindex="0"
            focusable="true"
        >
        <g class="cat-pet__pose cat-pet__pose--sit cat-pet__pose--look-around">
        <g class="cat-mascot__idle">
            <g class="cat-mascot__tail">
                <path d="M151 145C174 151 188 139 185 121C183 109 192 103 199 111C208 122 201 148 187 162C176 173 162 174 151 166" fill="none" stroke="#231B2E" stroke-width="12" stroke-linecap="round" />
            </g>

            <ellipse class="cat-pet__body" cx="110" cy="132" rx="60" ry="52" fill="#231B2E" />

            <g class="cat-mascot__head-idle">
              <g class="cat-mascot__head">
                <g class="cat-mascot__ears">
                    <g class="cat-mascot__ear cat-mascot__ear--left">
                        <path d="M65 70L54 25C53 19 59 16 64 20L96 43L65 70Z" fill="#231B2E" />
                          <path d="M66 59L60 29L84 46L66 59Z" fill="#F7A8C4" />
                      </g>
                    <g class="cat-mascot__ear cat-mascot__ear--right">
                        <path d="M155 70L166 25C167 19 161 16 156 20L124 43L155 70Z" fill="#231B2E" />
                        <path d="M154 59L160 29L136 46L154 59Z" fill="#F7A8C4" />
                    </g>
                </g>

                <ellipse class="cat-mascot__head-shape" cx="110" cy="83" rx="52" ry="45" fill="#231B2E" />

                <g class="cat-mascot__eyes">
                    <ellipse cx="88" cy="78" rx="7" ry="8" fill="#FFFFFF" />
                    <ellipse cx="132" cy="78" rx="7" ry="8" fill="#FFFFFF" />
                </g>

                <g class="cat-mascot__pupils">
                    <circle cx="89" cy="78" r="3.3" fill="#231B2E" />
                    <circle cx="133" cy="78" r="3.3" fill="#231B2E" />
                    <circle cx="90" cy="76.5" r="1.1" fill="#FFFFFF" />
                    <circle cx="134" cy="76.5" r="1.1" fill="#FFFFFF" />
                </g>

                <g class="cat-mascot__eyelids">
                    <ellipse cx="88" cy="78" rx="7.5" ry="8.5" fill="#231B2E" />
                    <ellipse cx="132" cy="78" rx="7.5" ry="8.5" fill="#231B2E" />
                </g>

                <g class="cat-mascot__sleepy-eyes" fill="none" stroke="#FFFFFF" stroke-width="2.6" stroke-linecap="round">
                    <path d="M80 78Q88 84 96 78" />
                    <path d="M124 78Q132 84 140 78" />
                </g>

                <g class="cat-mascot__happy-eyes" fill="none" stroke="#FFFFFF" stroke-width="3" stroke-linecap="round">
                    <path d="M80 80Q88 67 96 80" />
                    <path d="M124 80Q132 67 140 80" />
                </g>

                <g class="cat-mascot__sparkle-eyes" fill="#FDE68A">
                    <path d="M88 68L90.5 76L98 78.5L90.5 81L88 89L85.5 81L78 78.5L85.5 76Z" />
                    <path d="M132 68L134.5 76L142 78.5L134.5 81L132 89L129.5 81L122 78.5L129.5 76Z" />
                </g>

                <g class="cat-mascot__worried-eyes" fill="none" stroke="#FFFFFF" stroke-width="2.5" stroke-linecap="round">
                    <path d="M79 70Q87 73 95 70" />
                    <path d="M125 70Q133 73 141 70" />
                </g>

                <g class="cat-mascot__wink-eye" fill="none" stroke="#FFFFFF" stroke-width="3" stroke-linecap="round">
                    <path d="M80 77Q88 83 96 77" />
                </g>

                <g class="cat-mascot__blush">
                    <ellipse cx="74" cy="95" rx="7" ry="3.5" fill="#F48FB1" fill-opacity="0.72" />
                    <ellipse cx="146" cy="95" rx="7" ry="3.5" fill="#F48FB1" fill-opacity="0.72" />
                </g>

                <g class="cat-mascot__mouth">
                    <path class="cat-mascot__mouth-neutral" d="M101 99C103 104 108 104 110 99C112 104 117 104 119 99" stroke="#FFFFFF" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" />
                    <path class="cat-mascot__smile" d="M100 98C103 107 108 109 110 101C112 109 117 107 120 98" stroke="#FFFFFF" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" />
                    <path class="cat-mascot__mouth-worried" d="M102 106Q110 97 118 106" stroke="#FFFFFF" stroke-width="2.5" stroke-linecap="round" />
                    <path class="cat-mascot__mouth-sleepy" d="M106 102Q110 100 114 102" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round" />
                    <ellipse class="cat-mascot__yawn-mouth" cx="110" cy="104" rx="5" ry="7" fill="#F48FB1" stroke="#FFFFFF" stroke-width="2" />
                </g>

                <path d="M110 91L106 88L114 88Z" fill="#F7A8C4" />

                <g class="cat-mascot__counting-numbers" fill="#6D4BB3" font-family="sans-serif" font-size="8" font-weight="700">
                    <text class="cat-mascot__number cat-mascot__number--one" x="61" y="137">+1</text>
                    <text class="cat-mascot__number cat-mascot__number--two" x="157" y="128">+2</text>
                    <text class="cat-mascot__number cat-mascot__number--three" x="71" y="116">₱</text>
                </g>

                <g class="cat-mascot__whiskers" fill="none" stroke="#5B4B75" stroke-width="1.8" stroke-linecap="round">
                    <path d="M52 88L69 91M50 97L68 97M53 106L70 102" />
                    <path d="M168 91L185 88M170 97L188 97M168 102L187 106" />
                </g>
                </g>
            </g>

            <g class="cat-mascot__gold-coin">
                <g class="cat-mascot__coin-spin">
                    <circle cx="110" cy="166" r="32" fill="#F6C453" stroke="#E0A526" stroke-width="3" />
                    <circle cx="110" cy="166" r="25" fill="#FCD36A" />
                    <ellipse cx="110" cy="172" rx="8.5" ry="6.5" fill="#D99B26" />
                    <circle cx="101" cy="162" r="3.2" fill="#D99B26" />
                    <circle cx="107" cy="158" r="3.2" fill="#D99B26" />
                    <circle cx="113" cy="158" r="3.2" fill="#D99B26" />
                    <circle cx="119" cy="162" r="3.2" fill="#D99B26" />
                </g>
                <path class="cat-mascot__coin-shine" d="M91 150A27 27 0 0 1 124 143L91 179Z" fill="#FFFFFF" />
            </g>

            <g class="cat-mascot__saved-coins" fill="#F6C453" stroke="#D99B26" stroke-width="1.5">
                <g class="cat-mascot__saved-coin cat-mascot__saved-coin--one">
                    <circle cx="67" cy="119" r="7" />
                    <path d="M65 119H69M67 117V121" stroke="#9A6B18" stroke-linecap="round" />
                </g>
                <g class="cat-mascot__saved-coin cat-mascot__saved-coin--two">
                    <circle cx="154" cy="112" r="6" />
                    <path d="M152 112H156M154 110V114" stroke="#9A6B18" stroke-linecap="round" />
                </g>
            </g>

            <path class="cat-mascot__sweat" d="M168 78C168 78 162 86 162 90A6 6 0 0 0 174 90C174 86 168 78 168 78Z" fill="#8ED8F4" />

            <g class="cat-mascot__sleepy-zs" fill="#6D4BB3" font-family="sans-serif" font-weight="800">
                <text class="cat-mascot__sleepy-z cat-mascot__sleepy-z--one" x="166" y="52" font-size="10">z</text>
                <text class="cat-mascot__sleepy-z cat-mascot__sleepy-z--two" x="177" y="41" font-size="13">z</text>
                <text class="cat-mascot__sleepy-z cat-mascot__sleepy-z--three" x="190" y="27" font-size="16">z</text>
            </g>

            <g class="cat-mascot__reaction-heart" fill="#E875A4">
                <path d="M180 87C178 83 171 84 171 90C171 96 180 101 180 101C180 101 189 96 189 90C189 84 182 83 180 87Z" />
            </g>

            <g class="cat-mascot__reaction-sparkles" fill="#FDE68A">
                <path d="M179 83L182 92L191 95L182 98L179 107L176 98L167 95L176 92Z" />
                <path d="M54 111L56 117L62 119L56 121L54 127L52 121L46 119L52 117Z" />
            </g>

            <g class="cat-mascot__paws">
                <g class="cat-mascot__paw cat-mascot__paw--wave cat-mascot__paw--left">
                    <ellipse cx="79" cy="162" rx="11" ry="8" fill="#231B2E" stroke="#3B2E52" stroke-width="1.5" />
                    <ellipse cx="79" cy="162" rx="4" ry="2.5" fill="#F7A8C4" />
                </g>
                <g class="cat-mascot__paw cat-mascot__paw--right">
                    <ellipse cx="141" cy="162" rx="11" ry="8" fill="#231B2E" stroke="#3B2E52" stroke-width="1.5" />
                    <ellipse cx="141" cy="162" rx="4" ry="2.5" fill="#F7A8C4" />
                </g>
            </g>

            <g class="cat-mascot__swish cat-mascot__swish--left" fill="none" stroke="#FFFFFF" stroke-width="2.5" stroke-linecap="round">
                <path d="M45 145L54 138M42 154L51 150M50 160L56 155" />
            </g>
            <g class="cat-mascot__swish cat-mascot__swish--right" fill="none" stroke="#FFFFFF" stroke-width="2.5" stroke-linecap="round">
                <path d="M175 145L166 138M178 154L169 150M170 160L164 155" />
            </g>

            <g class="cat-mascot__hearts" fill="#5D3CB8">
                <path class="cat-mascot__heart cat-mascot__heart--one" d="M31 67C29 63 22 64 22 70C22 76 31 81 31 81C31 81 40 76 40 70C40 64 33 63 31 67Z" />
                <path class="cat-mascot__heart cat-mascot__heart--two" d="M190 60C188 56 181 57 181 63C181 69 190 74 190 74C190 74 199 69 199 63C199 57 192 56 190 60Z" />
                <path class="cat-mascot__heart cat-mascot__heart--three" d="M199 101C197 97 190 98 190 104C190 110 199 115 199 115C199 115 208 110 208 104C208 98 201 97 199 101Z" fill="#724FD6" />
                <path class="cat-mascot__pop-heart" d="M161 44C159 40 152 41 152 47C152 53 161 58 161 58C161 58 170 53 170 47C170 41 163 40 161 44Z" />
            </g>
        </g>
        </g>
        @if ($variant === 'resting')
            <g class="cat-pet__pose cat-pet__pose--walk" aria-hidden="true">
                <g class="cat-pet__tail">
                    <path d="M62 145C37 150 24 137 30 120C34 109 45 105 53 113C60 121 51 129 45 126" fill="none" stroke="#231B2E" stroke-width="12" stroke-linecap="round" />
                </g>
                <ellipse class="cat-pet__body" cx="108" cy="142" rx="61" ry="34" fill="#231B2E" />
                <g class="cat-pet__leg cat-pet__leg--back-right">
                    <path d="M72 146C65 154 66 172 72 181L85 181C91 170 88 153 83 145Z" fill="#231B2E" />
                    <ellipse cx="79" cy="181" rx="11" ry="6" fill="#231B2E" />
                    <ellipse cx="79" cy="182" rx="4" ry="2" fill="#F7A8C4" />
                </g>
                <g class="cat-pet__leg cat-pet__leg--front-left">
                    <path d="M133 143C128 155 130 171 136 181L149 181C155 170 152 153 147 142Z" fill="#231B2E" />
                    <ellipse cx="143" cy="181" rx="11" ry="6" fill="#231B2E" />
                    <ellipse cx="143" cy="182" rx="4" ry="2" fill="#F7A8C4" />
                </g>
                <g class="cat-pet__leg cat-pet__leg--back-left">
                    <path d="M88 145C83 157 85 173 91 182L103 182C108 170 106 153 102 143Z" fill="#30243E" />
                    <ellipse cx="97" cy="182" rx="10" ry="5.5" fill="#30243E" />
                    <ellipse cx="97" cy="183" rx="3.5" ry="1.8" fill="#F7A8C4" />
                </g>
                <g class="cat-pet__leg cat-pet__leg--front-right">
                    <path d="M151 142C147 155 149 171 155 181L168 181C173 169 170 152 166 141Z" fill="#30243E" />
                    <ellipse cx="162" cy="181" rx="10" ry="5.5" fill="#30243E" />
                    <ellipse cx="162" cy="182" rx="3.5" ry="1.8" fill="#F7A8C4" />
                </g>
                <g class="cat-pet__head cat-mascot__head">
                    <g class="cat-pet__ears cat-mascot__ears">
                        <path d="M112 77L105 39C104 33 110 31 115 35L138 56L112 77Z" fill="#231B2E" />
                        <path d="M115 67L111 43L131 59Z" fill="#F7A8C4" />
                        <path d="M157 69L166 35C168 29 174 31 175 37L178 67L157 69Z" fill="#231B2E" />
                        <path d="M164 62L170 40L173 61Z" fill="#F7A8C4" />
                    </g>
                    <ellipse cx="146" cy="87" rx="39" ry="35" fill="#231B2E" />
                    <g class="cat-mascot__eyes">
                        <ellipse cx="135" cy="84" rx="6.5" ry="7.5" fill="#FFFFFF" />
                        <ellipse cx="157" cy="84" rx="6.5" ry="7.5" fill="#FFFFFF" />
                    </g>
                    <g class="cat-mascot__pupils">
                        <circle cx="136" cy="84" r="3" fill="#231B2E" />
                        <circle cx="158" cy="84" r="3" fill="#231B2E" />
                    </g>
                    <g class="cat-mascot__eyelids">
                        <ellipse cx="135" cy="84" rx="7" ry="8" fill="#231B2E" />
                        <ellipse cx="157" cy="84" rx="7" ry="8" fill="#231B2E" />
                    </g>
                    <g class="cat-mascot__sleepy-eyes" fill="none" stroke="#FFFFFF" stroke-width="2.4" stroke-linecap="round">
                        <path d="M128 84Q135 90 142 84M150 84Q157 90 164 84" />
                    </g>
                    <g class="cat-mascot__happy-eyes" fill="none" stroke="#FFFFFF" stroke-width="3" stroke-linecap="round">
                        <path d="M128 86Q135 73 142 86M150 86Q157 73 164 86" />
                    </g>
                    <g class="cat-mascot__sparkle-eyes" fill="#FDE68A">
                        <path d="M135 75L137 81L143 83L137 85L135 91L133 85L127 83L133 81Z" />
                        <path d="M157 75L159 81L165 83L159 85L157 91L155 85L149 83L155 81Z" />
                    </g>
                    <g class="cat-mascot__worried-eyes" fill="none" stroke="#FFFFFF" stroke-width="2.5" stroke-linecap="round">
                        <path d="M128 78Q135 81 142 78M150 78Q157 81 164 78" />
                    </g>
                    <g class="cat-mascot__wink-eye" fill="none" stroke="#FFFFFF" stroke-width="3" stroke-linecap="round">
                        <path d="M128 84Q135 90 142 84" />
                    </g>
                    <g class="cat-mascot__blush">
                        <ellipse cx="127" cy="101" rx="6" ry="3" fill="#F48FB1" fill-opacity="0.72" />
                        <ellipse cx="166" cy="101" rx="6" ry="3" fill="#F48FB1" fill-opacity="0.72" />
                    </g>
                    <path d="M147 94L143 91L151 91Z" fill="#F7A8C4" />
                    <path class="cat-mascot__mouth-neutral" d="M141 100Q147 105 153 100" fill="none" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round" />
                    <path class="cat-mascot__smile" d="M140 99Q147 108 154 99" fill="none" stroke="#FFFFFF" stroke-width="2.4" stroke-linecap="round" />
                    <path class="cat-mascot__mouth-worried" d="M141 104Q147 98 153 104" fill="none" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round" />
                    <path class="cat-mascot__mouth-sleepy" d="M143 101Q147 99 151 101" fill="none" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round" />
                    <ellipse class="cat-mascot__yawn-mouth" cx="147" cy="102" rx="4" ry="5" fill="#F48FB1" />
                    <g class="cat-pet__whiskers cat-mascot__whiskers" fill="none" stroke="#FFFFFF" stroke-width="1.6" stroke-linecap="round">
                        <path d="M112 94L130 96M111 101L129 101M115 108L131 104M163 96L181 92M164 101L183 101M163 104L180 109" />
                    </g>
                </g>
            </g>

            <g class="cat-pet__pose cat-pet__pose--lie-down" aria-hidden="true">
                <g class="cat-pet__tail">
                    <path d="M58 150C32 158 40 188 72 190C101 192 123 180 145 185C161 189 171 182 166 173" fill="none" stroke="#231B2E" stroke-width="12" stroke-linecap="round" />
                </g>
                <ellipse class="cat-pet__body" cx="109" cy="155" rx="70" ry="30" fill="#231B2E" />
                <g class="cat-pet__leg">
                    <ellipse cx="79" cy="174" rx="17" ry="8" fill="#30243E" />
                    <ellipse cx="132" cy="176" rx="18" ry="8" fill="#231B2E" />
                    <ellipse cx="78" cy="174" rx="5" ry="2.5" fill="#F7A8C4" />
                    <ellipse cx="132" cy="176" rx="5" ry="2.5" fill="#F7A8C4" />
                </g>
                <g class="cat-pet__head cat-mascot__head">
                    <g class="cat-pet__ears cat-mascot__ears">
                        <path d="M126 120L119 83C118 77 124 75 129 79L151 98L126 120Z" fill="#231B2E" />
                        <path d="M129 110L125 87L145 102Z" fill="#F7A8C4" />
                        <path d="M166 113L175 80C177 74 183 76 184 82L187 111L166 113Z" fill="#231B2E" />
                        <path d="M173 106L179 85L182 105Z" fill="#F7A8C4" />
                    </g>
                    <ellipse cx="154" cy="128" rx="38" ry="33" fill="#231B2E" />
                    <g class="cat-mascot__eyes">
                        <ellipse cx="143" cy="125" rx="6.5" ry="7.5" fill="#FFFFFF" />
                        <ellipse cx="165" cy="125" rx="6.5" ry="7.5" fill="#FFFFFF" />
                    </g>
                    <g class="cat-mascot__pupils">
                        <circle cx="144" cy="125" r="3" fill="#231B2E" />
                        <circle cx="166" cy="125" r="3" fill="#231B2E" />
                    </g>
                    <g class="cat-mascot__eyelids">
                        <ellipse cx="143" cy="125" rx="7" ry="8" fill="#231B2E" />
                        <ellipse cx="165" cy="125" rx="7" ry="8" fill="#231B2E" />
                    </g>
                    <g class="cat-mascot__sleepy-eyes" fill="none" stroke="#FFFFFF" stroke-width="2.4" stroke-linecap="round">
                        <path d="M136 125Q143 131 150 125M158 125Q165 131 172 125" />
                    </g>
                    <g class="cat-mascot__happy-eyes" fill="none" stroke="#FFFFFF" stroke-width="3" stroke-linecap="round">
                        <path d="M136 127Q143 114 150 127M158 127Q165 114 172 127" />
                    </g>
                    <g class="cat-mascot__sparkle-eyes" fill="#FDE68A">
                        <path d="M143 116L145 122L151 124L145 126L143 132L141 126L135 124L141 122Z" />
                        <path d="M165 116L167 122L173 124L167 126L165 132L163 126L157 124L163 122Z" />
                    </g>
                    <g class="cat-mascot__worried-eyes" fill="none" stroke="#FFFFFF" stroke-width="2.5" stroke-linecap="round">
                        <path d="M136 119Q143 122 150 119M158 119Q165 122 172 119" />
                    </g>
                    <g class="cat-mascot__wink-eye" fill="none" stroke="#FFFFFF" stroke-width="3" stroke-linecap="round">
                        <path d="M136 125Q143 131 150 125" />
                    </g>
                    <g class="cat-mascot__happy-eyes" fill="none" stroke="#FFFFFF" stroke-width="3" stroke-linecap="round">
                        <path d="M136 127Q143 114 150 127M158 127Q165 114 172 127" />
                    </g>
                    <g class="cat-mascot__sparkle-eyes" fill="#FDE68A">
                        <path d="M143 116L145 122L151 124L145 126L143 132L141 126L135 124L141 122Z" />
                        <path d="M165 116L167 122L173 124L167 126L165 132L163 126L157 124L163 122Z" />
                    </g>
                    <g class="cat-mascot__worried-eyes" fill="none" stroke="#FFFFFF" stroke-width="2.5" stroke-linecap="round">
                        <path d="M136 119Q143 122 150 119M158 119Q165 122 172 119" />
                    </g>
                    <g class="cat-mascot__wink-eye" fill="none" stroke="#FFFFFF" stroke-width="3" stroke-linecap="round">
                        <path d="M136 125Q143 131 150 125" />
                    </g>
                    <g class="cat-mascot__blush">
                        <ellipse cx="135" cy="142" rx="6" ry="3" fill="#F48FB1" fill-opacity="0.72" />
                        <ellipse cx="174" cy="142" rx="6" ry="3" fill="#F48FB1" fill-opacity="0.72" />
                    </g>
                    <path d="M155 135L151 132L159 132Z" fill="#F7A8C4" />
                    <path class="cat-mascot__mouth-neutral" d="M149 141Q155 146 161 141" fill="none" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round" />
                    <path class="cat-mascot__smile" d="M148 140Q155 149 162 140" fill="none" stroke="#FFFFFF" stroke-width="2.4" stroke-linecap="round" />
                    <path class="cat-mascot__mouth-worried" d="M149 145Q155 139 161 145" fill="none" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round" />
                    <path class="cat-mascot__mouth-sleepy" d="M151 142Q155 140 159 142" fill="none" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round" />
                    <ellipse class="cat-mascot__yawn-mouth" cx="155" cy="143" rx="4" ry="5" fill="#F48FB1" />
                    <g class="cat-pet__whiskers cat-mascot__whiskers" fill="none" stroke="#FFFFFF" stroke-width="1.6" stroke-linecap="round">
                        <path d="M120 135L137 137M119 142L136 142M123 149L138 145M171 137L189 133M172 142L191 142M171 145L188 150" />
                    </g>
                </g>
            </g>

            <g class="cat-pet__pose cat-pet__pose--stretch" aria-hidden="true">
                <g class="cat-pet__tail">
                    <path d="M57 154C30 148 25 122 42 110C54 102 62 111 56 121" fill="none" stroke="#231B2E" stroke-width="12" stroke-linecap="round" />
                </g>
                <path class="cat-pet__body" d="M54 158C74 133 119 119 155 139C171 148 178 165 166 174C143 190 82 182 54 158Z" fill="#231B2E" />
                <g class="cat-pet__leg cat-pet__leg--back-right">
                    <path d="M69 163L46 177L39 171L60 151Z" fill="#231B2E" />
                    <ellipse cx="41" cy="175" rx="10" ry="6" fill="#231B2E" />
                </g>
                <g class="cat-pet__leg cat-pet__leg--back-left">
                    <path d="M81 167L61 185L54 179L72 157Z" fill="#30243E" />
                    <ellipse cx="57" cy="184" rx="9" ry="5" fill="#30243E" />
                </g>
                <g class="cat-pet__leg cat-pet__leg--front-left">
                    <path d="M145 145L179 164L198 164L198 171L173 174L139 159Z" fill="#231B2E" />
                    <ellipse cx="199" cy="168" rx="10" ry="6" fill="#231B2E" />
                </g>
                <g class="cat-pet__leg cat-pet__leg--front-right">
                    <path d="M151 151L182 174L203 175L201 182L176 183L143 165Z" fill="#30243E" />
                    <ellipse cx="202" cy="179" rx="10" ry="6" fill="#30243E" />
                </g>
                <g class="cat-pet__head cat-mascot__head">
                    <g class="cat-pet__ears cat-mascot__ears">
                        <path d="M130 79L122 42C121 36 127 34 132 38L153 58L130 79Z" fill="#231B2E" />
                        <path d="M133 69L128 46L147 61Z" fill="#F7A8C4" />
                        <path d="M169 73L179 40C181 34 187 36 188 42L190 72L169 73Z" fill="#231B2E" />
                        <path d="M176 66L183 45L185 65Z" fill="#F7A8C4" />
                    </g>
                    <ellipse cx="158" cy="89" rx="38" ry="34" fill="#231B2E" />
                    <g class="cat-mascot__eyes">
                        <ellipse cx="147" cy="86" rx="6.5" ry="7.5" fill="#FFFFFF" />
                        <ellipse cx="169" cy="86" rx="6.5" ry="7.5" fill="#FFFFFF" />
                    </g>
                    <g class="cat-mascot__pupils">
                        <circle cx="148" cy="86" r="3" fill="#231B2E" />
                        <circle cx="170" cy="86" r="3" fill="#231B2E" />
                    </g>
                    <g class="cat-mascot__eyelids">
                        <ellipse cx="147" cy="86" rx="7" ry="8" fill="#231B2E" />
                        <ellipse cx="169" cy="86" rx="7" ry="8" fill="#231B2E" />
                    </g>
                    <g class="cat-mascot__sleepy-eyes" fill="none" stroke="#FFFFFF" stroke-width="2.4" stroke-linecap="round">
                        <path d="M140 86Q147 92 154 86M162 86Q169 92 176 86" />
                    </g>
                    <g class="cat-mascot__happy-eyes" fill="none" stroke="#FFFFFF" stroke-width="3" stroke-linecap="round">
                        <path d="M140 88Q147 75 154 88M162 88Q169 75 176 88" />
                    </g>
                    <g class="cat-mascot__sparkle-eyes" fill="#FDE68A">
                        <path d="M147 77L149 83L155 85L149 87L147 93L145 87L139 85L145 83Z" />
                        <path d="M169 77L171 83L177 85L171 87L169 93L167 87L161 85L167 83Z" />
                    </g>
                    <g class="cat-mascot__worried-eyes" fill="none" stroke="#FFFFFF" stroke-width="2.5" stroke-linecap="round">
                        <path d="M140 79Q147 82 154 79M162 79Q169 82 176 79" />
                    </g>
                    <g class="cat-mascot__wink-eye" fill="none" stroke="#FFFFFF" stroke-width="3" stroke-linecap="round">
                        <path d="M140 86Q147 92 154 86" />
                    </g>
                    <g class="cat-mascot__blush">
                        <ellipse cx="139" cy="103" rx="6" ry="3" fill="#F48FB1" fill-opacity="0.72" />
                        <ellipse cx="178" cy="103" rx="6" ry="3" fill="#F48FB1" fill-opacity="0.72" />
                    </g>
                    <path d="M159 96L155 93L163 93Z" fill="#F7A8C4" />
                    <path class="cat-mascot__mouth-neutral" d="M153 102Q159 107 165 102" fill="none" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round" />
                    <path class="cat-mascot__smile" d="M152 101Q159 110 166 101" fill="none" stroke="#FFFFFF" stroke-width="2.4" stroke-linecap="round" />
                    <path class="cat-mascot__mouth-worried" d="M153 106Q159 100 165 106" fill="none" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round" />
                    <path class="cat-mascot__mouth-sleepy" d="M155 103Q159 101 163 103" fill="none" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round" />
                    <ellipse class="cat-mascot__yawn-mouth" cx="159" cy="104" rx="4" ry="5" fill="#F48FB1" />
                    <g class="cat-pet__whiskers cat-mascot__whiskers" fill="none" stroke="#FFFFFF" stroke-width="1.6" stroke-linecap="round">
                        <path d="M124 96L141 98M123 103L140 103M127 110L142 106M175 98L193 94M176 103L195 103M175 106L192 111" />
                    </g>
                </g>
            </g>

            <g class="cat-pet__pose cat-pet__pose--sleep" aria-hidden="true">
                <g class="cat-pet__tail">
                    <path d="M58 151C31 160 40 189 72 190C101 192 123 180 145 185C161 189 171 182 166 173" fill="none" stroke="#231B2E" stroke-width="12" stroke-linecap="round" />
                </g>
                <ellipse class="cat-pet__body" cx="109" cy="155" rx="70" ry="30" fill="#231B2E" />
                <g class="cat-pet__leg">
                    <ellipse cx="79" cy="174" rx="17" ry="8" fill="#30243E" />
                    <ellipse cx="132" cy="176" rx="18" ry="8" fill="#231B2E" />
                    <ellipse cx="78" cy="174" rx="5" ry="2.5" fill="#F7A8C4" />
                    <ellipse cx="132" cy="176" rx="5" ry="2.5" fill="#F7A8C4" />
                </g>
                <g class="cat-pet__head cat-mascot__head">
                    <g class="cat-pet__ears cat-mascot__ears">
                        <path d="M126 120L119 83C118 77 124 75 129 79L151 98L126 120Z" fill="#231B2E" />
                        <path d="M129 110L125 87L145 102Z" fill="#F7A8C4" />
                        <path d="M166 113L175 80C177 74 183 76 184 82L187 111L166 113Z" fill="#231B2E" />
                        <path d="M173 106L179 85L182 105Z" fill="#F7A8C4" />
                    </g>
                    <ellipse cx="154" cy="128" rx="38" ry="33" fill="#231B2E" />
                    <g class="cat-mascot__eyes">
                        <ellipse cx="143" cy="125" rx="6.5" ry="7.5" fill="#FFFFFF" />
                        <ellipse cx="165" cy="125" rx="6.5" ry="7.5" fill="#FFFFFF" />
                    </g>
                    <g class="cat-mascot__pupils">
                        <circle cx="144" cy="125" r="3" fill="#231B2E" />
                        <circle cx="166" cy="125" r="3" fill="#231B2E" />
                    </g>
                    <g class="cat-mascot__eyelids">
                        <ellipse cx="143" cy="125" rx="7" ry="8" fill="#231B2E" />
                        <ellipse cx="165" cy="125" rx="7" ry="8" fill="#231B2E" />
                    </g>
                    <g class="cat-mascot__sleepy-eyes" fill="none" stroke="#FFFFFF" stroke-width="2.4" stroke-linecap="round">
                        <path d="M136 125Q143 131 150 125M158 125Q165 131 172 125" />
                    </g>
                    <g class="cat-mascot__blush">
                        <ellipse cx="135" cy="142" rx="6" ry="3" fill="#F48FB1" fill-opacity="0.72" />
                        <ellipse cx="174" cy="142" rx="6" ry="3" fill="#F48FB1" fill-opacity="0.72" />
                    </g>
                    <path d="M155 135L151 132L159 132Z" fill="#F7A8C4" />
                    <path class="cat-mascot__mouth-neutral" d="M149 141Q155 146 161 141" fill="none" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round" />
                    <path class="cat-mascot__smile" d="M148 140Q155 149 162 140" fill="none" stroke="#FFFFFF" stroke-width="2.4" stroke-linecap="round" />
                    <path class="cat-mascot__mouth-worried" d="M149 145Q155 139 161 145" fill="none" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round" />
                    <path class="cat-mascot__mouth-sleepy" d="M151 142Q155 140 159 142" fill="none" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round" />
                    <ellipse class="cat-mascot__yawn-mouth" cx="155" cy="143" rx="4" ry="5" fill="#F48FB1" />
                    <g class="cat-pet__whiskers cat-mascot__whiskers" fill="none" stroke="#FFFFFF" stroke-width="1.6" stroke-linecap="round">
                        <path d="M120 135L137 137M119 142L136 142M123 149L138 145M171 137L189 133M172 142L191 142M171 145L188 150" />
                    </g>
                </g>
                <g class="cat-pet__sleep-zs" fill="#6D4BB3" font-family="sans-serif" font-weight="800">
                    <text x="178" y="93" font-size="10">z</text>
                    <text x="189" y="80" font-size="13">z</text>
                    <text x="201" y="64" font-size="16">z</text>
                </g>
            </g>
        @endif
        </svg>
        <span class="cat-mascot__meow" role="status" aria-live="polite"></span>
        <span class="cat-mascot__mood-bubble" aria-hidden="true">...</span>
    </div>
</div>
