<div>
    <x-breadcrumb-with-image title="General Managers" watermark="General Managers" :bg="$bg"/>

    <div class="bread-crumb-large-area tmp-section-gapBottom pt--80 pt_md--40 pt_sm--40">
        <div class="container">
            <div class="row">
                @foreach($gms as $gm)
                    <x-manager 
						:name="$gm->name"
						:designation="$gm->designation"
						:department="$gm->department"
						:location="$gm->location"
						:image="$gm->getFirstMediaUrl('gms')"
					/>
                @endforeach
            </div>
        </div>
    </div>
</div>