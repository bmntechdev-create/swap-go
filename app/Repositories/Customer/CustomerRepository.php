<?php

namespace App\Repositories\Customer;

use App\Models\Address;
use App\Models\Customer;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class CustomerRepository
{
    /**
     * Validation rules for customer creation
     */
    private function getCreateValidationRules()
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:customers,email',
            'phone' => 'nullable|string|max:20',
            'company_name' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'status' => 'required|boolean',
            'password' => 'required|string|min:8|confirmed',
            // Address validation
            'address_line_1' => 'required|string|max:255',
            'address_line_2' => 'nullable|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'country_id' => 'required|exists:countries,id',
        ];
    }

    /**
     * Validation rules for customer update
     */
    private function getUpdateValidationRules(Customer $customer)
    {
        return [
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('customers')->ignore($customer->id)],
            'phone' => 'nullable|string|max:20',
            'company_name' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'status' => 'required|boolean',
            'password' => 'nullable|string|min:8|confirmed',
            // Address validation
            'address_line_1' => 'required|string|max:255',
            'address_line_2' => 'nullable|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'country_id' => 'required|exists:countries,id',
        ];
    }

    /**
     * Validation rules for password update
     */
    private function getPasswordValidationRules()
    {
        return [
            'password' => 'required|string|min:8|confirmed',
        ];
    }

    /**
     * Validate customer data for creation
     */
    public function validateCreateData($data)
    {
        return Validator::make($data, $this->getCreateValidationRules());
    }

    /**
     * Validate customer data for update
     */
    public function validateUpdateData($data, Customer $customer)
    {
        return Validator::make($data, $this->getUpdateValidationRules($customer));
    }

    /**
     * Validate password data
     */
    public function validatePasswordData($data)
    {
        return Validator::make($data, $this->getPasswordValidationRules());
    }

    /**
     * Validate customer filters
     */
    public function validateFilters($filters)
    {
        return Validator::make($filters, [
            'search' => 'nullable|string|max:255',
            'status' => 'nullable|boolean',
        ]);
    }

    /**
     * Get all customers with filtering
     */
    public function getAllCustomers($filters = [])
    {
        $query = Customer::query();

        if (isset($filters['search']) && $filters['search']) {
            $query->where(function ($q) use ($filters) {
                $q->where('name', 'like', "%{$filters['search']}%")
                    ->orWhere('email', 'like', "%{$filters['search']}%")
                    ->orWhere('phone', 'like', "%{$filters['search']}%")
                    ->orWhere('company_name', 'like', "%{$filters['search']}%");
            });
        }

        if (isset($filters['status']) && $filters['status']) {
            $query->where('status', $filters['status']);
        }

        return $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();
    }

    /**
     * Create a new customer
     */
    public function store($data)
    {
        $this->validateData($data);

        $customer = Customer::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'company_name' => $data['company_name'],
            'notes' => $data['notes'],
            'status' => $data['status'],
            'password' => Hash::make($data['password']),
        ]);

        // Create address for the customer
        $customer->addresses()->create([
            'address_line_1' => $data['address_line_1'],
            'address_line_2' => $data['address_line_2'] ?? null,
            'city' => $data['city'],
            'state' => $data['state'] ?? null,
            'postal_code' => $data['postal_code'] ?? null,
            'country_id' => $data['country_id'],
            'type' => 'primary',
        ]);

        return $customer;
    }

    /**
     * Update customer data
     */
    public function update($data, Customer $customer)
    {

        $this->validateData($data, true);

        $customer->name = $data['name'];
        $customer->email = $data['email'];
        $customer->phone = $data['phone'];
        $customer->company_name = $data['company_name'];
        $customer->notes = $data['notes'];
        $customer->status = $data['status'];
        $customer->save();

        $customer->addresses()->update([
            'address_line_1' => $data['address_line_1'],
            'address_line_2' => $data['address_line_2'] ?? null,
            'city' => $data['city'],
            'state' => $data['state'] ?? null,
            'postal_code' => $data['postal_code'] ?? null,
            'country_id' => $data['country_id'],
        ]);

        return $customer;
    }

    /**
     * Update customer status
     */
    public function updateStatus(Customer $customer)
    {
        $newStatus = !$customer->status;
        $customer->update(['status' => $newStatus]);
        return $customer;
    }

    /**
     * Update customer password
     */
    public function updatePassword($data, Customer $customer)
    {
        $customer->password = Hash::make($data['password']);
        $customer->save();
        return $customer;
    }

    /**
     * Delete customer
     */
    public function destroy(Customer $customer)
    {
        $customer->delete();
    }

    public function getAllActiveCustomers()
    {
        return Customer::where('status', true)->get();
    }

    public function getAllCustomersList()
    {
        return Customer::all();
    }

    public function getCustomersByStatus($status)
    {
        return Customer::where('status', $status)->get();
    }

    public function emailExists($email, $excludeId = null)
    {
        $query = Customer::where('email', $email);

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->exists();
    }

    /**
     * Get customer statistics
     */
    public function getCustomerStatistics()
    {
        return [
            'total' => Customer::count(),
            'active' => Customer::where('status', true)->count(),
            'inactive' => Customer::where('status', false)->count(),
        ];
    }

    public function validateData($data, $from_update = false)
    {
        return Validator::make($data, [
            $data,
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', $from_update ?  Rule::unique('customers')->ignore($data['id']) : Rule::unique('customers')],
            'phone' => 'nullable|string|max:20',
            'company_name' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'status' => 'required|boolean',
            'password' => 'nullable|string|min:8|confirmed',
            // Address validation
            'address_line_1' => 'required|string|max:255',
            'address_line_2' => 'nullable|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'country_id' => 'required|exists:countries,id',

        ])->validate();
    }
}
