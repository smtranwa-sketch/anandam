<div class="card-body">
    <table  class="{{ $attributes["table_class"]??"table table-bordered data-table"}}" id="{{$attributes["id"]??"data_table_id"}}" >
        {{$slot}}
    </table>
</div>