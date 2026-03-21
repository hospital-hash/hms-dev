<div class="row">
    <div class="col-sm-12">
        <div class="card ">
            <div class="card-body ">
                <div class="p-rl-20">
                    <ul class="nav customtab nav-tabs" role="tablist">
                        @foreach($allowedTypes as $typeKey => $typeLabel)
                        <li class="nav-item">
                            <a href="{{ route('hr.masters.index', $typeKey) }}"
                                class="nav-link {{ $type == $typeKey ? 'active' : '' }}"
                                @if($type == $typeKey)
                                    style="background:linear-gradient(141.55deg, #6FD943 3.46%, #6FD943 99.86%), #6FD943 !important;"
                                @else
                                    style="color:black"
                                @endif
                            >{{ $typeLabel }}</a>
                        </li>
                        @endforeach
                        <li class="nav-item">
                            <a href="{{ route('salary.components.index') }}"
                                class="nav-link {{ $type == $typeKey ? 'active' : '' }}"
                                @if($type == $typeKey)
                                    style="background:linear-gradient(141.55deg, #6FD943 3.46%, #6FD943 99.86%), #6FD943 !important;"
                                @else
                                    style="color:black"
                                @endif
                            >Salary Component</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>