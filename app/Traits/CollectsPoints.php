<?php

namespace App\Traits;

use laratrist\Royalty\Actions\ActionAbstract;
use laratrist\Royalty\Events\PointsGiven;
use laratrist\Royalty\Exceptions\PointModelMissingException;
use laratrist\Royalty\Formatters\PointsFormatter;

trait CollectsPoints
{
    /**
     * The "booting" method of the trait.
     *
     * @return void
     *
     */
    public static function bootCollectsPoints()
    {
        //
    }

    /**
     * Get the sum of user's points.
     *
     * @return mixed
     */
    public function points($keys = [])
    {
        return new PointsFormatter(
            $this->pointsRelation
                ->when(!empty($keys), function ($query) use ($keys) {
                    return $query->whereIn('key', $keys);
                })->sum('points')
        );
    }

    /**
     * Add given point to user.
     *
     * @param \laratrist\Royalty\Actions\ActionAbstract $action
     * @return void
     * @throws PointModelMissingException
     */
    public function givePoints(ActionAbstract $action, $points = null)
    {
        if (!$model = $action->getModel()) {
            throw new PointModelMissingException(
                __('Points model for key [:key] not found.', ['key' => $action->key()])
            );
        }
        $this->pointsRelation()->attach($model, ['points' => $points ?? $model->points]);

        if (in_array($action->key(), ['affiliate-point', 'client-affiliate-point'])) {
            $this->increment('affiliate_points', $points ?? $model->points);
            $this->increment('affiliate_balance', ($points ?? $model->points) * $model->conversion_rate);
        } else {
            $this->increment('user_points', $points ?? $model->points);
        }
    }


    /**
     * Add given point to user.
     *
     * @param \laratrist\Royalty\Actions\ActionAbstract $action
     * @return void
     * @throws PointModelMissingException
     */
    public function settlementPoints(ActionAbstract $action)
    {
        if (!$model = $action->getModel()) {
            throw new PointModelMissingException(
                __('Points model for key [:key] not found.', ['key' => $action->key()])
            );
        }

        $points = request()->get('points', $this->user_points);

        if ($action->key() == 'settlement-affiliate-point') {
            $points = $this->affiliate_balance / 0.1;
        }

        $this->pointsRelation()->attach($model, ['points' => $points]);

        if ($action->key() == 'settlement-affiliate-point') {
            $this->wallet
                ->depositFloat(amount: $this->affiliate_balance, confirmed: true, meta: [
                    'title'     => 'Point To Wallet',
                    'note'     => 'تسوية واستبدال النقاط'
                ]);

            $this->affiliate_points = 0;
            $this->affiliate_balance = 0;
            $this->save();
        } else {
            $this->decrement('user_points', $points > 0 ? $points : abs($points));
        }
    }


    /**
     * Get the user's points.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function pointsRelation()
    {
        return $this->belongsToMany(config('royalty.point.model'))->withPivot('points', 'id')
            ->withTimestamps();
    }
}
