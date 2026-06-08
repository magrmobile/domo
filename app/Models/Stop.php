<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;

class Stop extends Model
{
    protected $fillable = [
        'machine_id',
        'operator_id',
        'product_id',
        'color_id',
        'code_id',
        'conversion_id',
        'quantity',
        'meters',
        'comment',
        'stop_datetime_start',
        'stop_datetime_end'
    ];

    protected $hidden = [
        'code_id', 'product_id', 'color_id', 'conversion_id', 'created_at', 'updated_at'
    ];

    protected $appends = [
        'stop_datetime_start_12', 
        'stop_datetime_end_12', 
        'year',
        'month',
        'week',
        'date',
        'schedule',
        'process',
        'dayname_start', 
        'dayname_end', 
        'duration', 
        'machine_name',
        'warehouse',
        'operator_name',
        'product_name',
        'color_name',
        'stop_start',
        'stop_end',
        'stop_code',
        'code_description',
        'stop_type',
        'conversion_description'
    ];

    protected $dates = ['stop_datetime_start', 'stop_datetime_end', 'created_at', 'updated_at'];

    public function machine(): BelongsTo
    {
        return $this->belongsTo(Machine::class);
    }

    public function operator(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function family(): HasOneThrough
    {
        return $this->hasOneThrough(Family::class, Product::class);
    }

    public function color(): BelongsTo
    {
        return $this->belongsTo(Color::class);
    }

    public function code(): BelongsTo
    {
        return $this->belongsTo(Code::class);
    }

    public function conversion(): BelongsTo
    {
        return $this->belongsTo(Conversion::class);
    }

    // $stop->stop_datetime_start_12
    public function getStopDateTimeStart12Attribute()
    {
        setlocale(LC_ALL, 'es_ES');
        Carbon::setlocale('es');
        $date = new Carbon($this->stop_datetime_start);
        return $date->formatLocalized('%d %B, %Y').' '.$date->format('g:i:s a');
    }

    // $stop->stop_datetime_end_12
    public function getStopDateTimeEnd12Attribute()
    {
        setlocale(LC_ALL, 'es_ES');
        Carbon::setlocale('es');
        $date = new Carbon($this->stop_datetime_end);
        return $date->formatLocalized('%d %B, %Y').' '.$date->format('g:i:s a');
    }

    // $stop->year
    public function getYearAttribute()
    {
        return $this->stop_datetime_end->format('Y');
    }

    // $stop->month
    public function getMonthAttribute()
    {
        return $this->stop_datetime_end->format('m');
    }

    // $stop->week
    public function getWeekAttribute()
    {
        return $this->stop_datetime_end->format('w');
    }

    // $stop->date
    public function getDateAttribute()
    {
        return $this->stop_datetime_end->format('j/m/Y');
    }

    // $stop->dayname_start
    public function getDayNameStartAttribute()
    {
        setlocale(LC_ALL, 'es_ES.UTF-8');
        Carbon::setlocale('es');
        $date = new Carbon($this->stop_datetime_start);
        return $date->formatLocalized('%A');
    }

    // $stop->dayname_end
    public function getDayNameEndAttribute()
    {
        setlocale(LC_ALL, 'es_ES.UTF-8');
        Carbon::setlocale('es');
        $date = new Carbon($this->stop_datetime_end);
        return $date->formatLocalized('%A');
    }

    // $stop->schedule
    public function getScheduleAttribute()
    {
        $date = new Carbon($this->stop_datetime_start);
        $hour = $date->format('G');

        if($hour >= 7 && $hour <= 17) {
            return "D";
        } else {
            return "N";
        }
    }

    // $stop->process
    public function getProcessAttribute()
    {
        return $this->machine->process->description;
    }

    // $stop->warehouse
    public function getWarehouseAttribute()
    {
        return $this->machine->warehouse;
    }

    // $stop->stop_start
    public function getStopStartAttribute()
    {
        return $this->stop_datetime_start->format('H:i:s');
    }

    // $stop->stop_end
    public function getStopEndAttribute()
    {
        return $this->stop_datetime_end->format('H:i:s');
    }

    // $stop->duration
    public function getDurationAttribute()
    {
        $date1 = new Carbon($this->stop_datetime_start);
        $date2 = new Carbon($this->stop_datetime_end);

        $interval = $date1->diff($date2);

        return $interval->format('%H:%I:%s');
    }

    // $stop->stop_type
    public function getStopTypeAttribute()
    {
        return $this->code->type;
    }

    static public function createForOperator(Request $request, $operatorId) 
    {

        $data = $request->only([
            'machine_id',
            'product_id',
            'color_id',
            'code_id',
            'conversion_id',
            'quantity',
            'meters',
            'comment',
        ]);

        $machine_id = $request->machine_id;

        $data['operator_id'] = $operatorId;

        $date = Carbon::now();

        $lastStop = Stop::where('machine_id', $machine_id)
                        //->where('operator_id', $operatorId)
                        ->latest('id')
                        ->first();

        if($lastStop == null) {
            //$data['stop_datetime_start'] = auth()->user()->lastLoginAt();
            $data['stop_datetime_start'] = $date;
        } else {
            /*if($lastStop->stop_date_start == null) {
                Stop::where('id',$lastStop->id)->update(['stop_datetime_start' => $date]);
            } else {*/
                $data['stop_datetime_start'] = $lastStop->stop_datetime_end;
            //}
        }

        $data['stop_datetime_end'] = $date;

        return self::create($data);
    }
}
