<div>
    <x-breadcrumb-with-image title="Senior General Managers" watermark="Senior General Managers" :bg="$bg"/>

    <div class="bread-crumb-large-area tmp-section-gapBottom pt--80 pt_md--40 pt_sm--40">
        <div class="container">
            <div class="row">
                @foreach($sgms as $sgm)
                    <x-manager 
						:name="$sgm->name"
						:designation="$sgm->designation"
						:department="$sgm->department"
						:location="$sgm->location"
						:image="$sgm->getFirstMediaUrl('sgms')"
					/>
                @endforeach
            </div>
        </div>
    </div>
</div>