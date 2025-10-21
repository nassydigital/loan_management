<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerGroup extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'type',
    ];

    /**
     * Get all customers in this group
     */
    public function customers()
    {
        return $this->belongsToMany(Customer::class, 'customer_group_members')
                    ->withPivot('role')
                    ->withTimestamps();
    }

    /**
     * Add a customer to this group
     * 
     * @param int $customerId
     * @param string|null $role
     * @return void
     */
    public function addCustomer($customerId, $role = null)
    {
        $this->customers()->attach($customerId, ['role' => $role]);
    }

    /**
     * Remove a customer from this group
     * 
     * @param int $customerId
     * @return void
     */
    public function removeCustomer($customerId)
    {
        $this->customers()->detach($customerId);
    }
}