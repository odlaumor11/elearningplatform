        <h1><u>Discussion </u><br>{{strtoupper($discussions->name)}}</h1>

        <div class="nav-buttons-right">
            <div class="d-flex justify-content-end ml-2">
                <a class="btn btn-grey" href="{{route('studentview.responses',['uid' => $account->id, 'sid' => $subject->id,'did' => $moduleitem->id])}}" style="color: #1b1e24;  background-color: #1aa8f4ff;display: flex; align-items: center; border-color: #22232d;">
                    Reply Topic Discussion
                </a>
            </div>  
        </div>

        <div class="assignment-details">
            @if($discussions->content != NULL)
            <p><em>{{$discussions->content}}</em></p>
            @else
            <p><em>No additional details were added for this assignment.</em></p>
            @endif
        </div>
        

        <div class="dates-table">
            <table>
                <thead>
                    <tr>
                        <th  style="text-align: center;">Available from</th>
                        <th  style="text-align: center;">Until</th>
                    </tr>
                </thead>
                <tbody style="border-top: 1px solid #080808ff;">
                    <tr>
                        @if($discussions->available != NULL)
                        <td  style="text-align: center;">{{ \Carbon\Carbon::parse($discussions->available)->format('M j, Y g:i A') }}</td>
                        @else
                        <td  style="text-align: center;">-</td>
                        @endif
                        @if($discussions->until != NULL)
                        <td  style="text-align: center;">{{ \Carbon\Carbon::parse($discussions->until)->format('M j, Y g:i A') }}</td>
                        @else
                        <td style="text-align: center;">-</td>
                        @endif
                    </tr>
                </tbody>
            </table>
        </div>

