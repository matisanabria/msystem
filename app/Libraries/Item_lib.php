<?php

namespace app\Libraries;

use CodeIgniter\Model;
use CodeIgniter\Session\Session;
use App\Models\Stock_location;

/**
 * Item library
 *
 * Library with utilities to manage items
 */

class Item_lib
{
    private Session $session;
    private Stock_location $stock_location;

    public function __construct()
    {
        $this->session = Session();
        $this->stock_location = model(Stock_location::class);
    }

    /**
     * @return string
     */
    public function get_item_location(): string
    {
        $active = $this->stock_location->get_active_location_id('items');
        if ($active !== null) {
            $this->session->set('item_location', (string) $active);
        }

        if (!$this->session->get('item_location')) {
            // Default is not a user choice: set the session directly so it is not remembered as the active branch
            $this->session->set('item_location', $this->stock_location->get_default_location_id());
        }

        return $this->session->get('item_location');
    }

    /**
     * @param string|null $location
     * @return void
     */
    public function set_item_location(?string $location): void
    {
        $this->session->set('item_location', $location);
        $this->stock_location->remember_location($location, 'items');
    }

    /**
     * @return void
     */
    public function clear_item_location(): void    // TODO: This isn't called from anywhere in the code.
    {
        $this->session->remove('item_location');
    }
}
