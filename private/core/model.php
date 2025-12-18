<?php

/**
 * main model
 */
class Model extends Database
{
	public $errors = array();

	public function __construct()
	{
		// code...
		if (!property_exists($this, 'table')) {
			$this->table = strtolower($this::class) . "s";
		}
	}


	protected function get_primary_key($table)
	{

		$query = "SHOW KEYS from $table WHERE Key_name = 'PRIMARY' ";
		$db = new Database();
		$data = $db->query($query);

		if (!empty($data[0])) {
			return $data[0]->Column_name;
		}
		return 'id';
	}

	public function where($column, $value, $orderby = 'desc', $limit = 10, $offset = 0)
	{

		$column = addslashes($column);
		$primary_key = $this->get_primary_key($this->table);

		$query = "select * from $this->table where $column = :value order by $primary_key $orderby limit $limit offset $offset";
		$data = $this->query($query, [
			'value' => $value
		]);

		//run functions after select
		if (is_array($data)) {
			if (property_exists($this, 'afterSelect')) {
				foreach ($this->afterSelect as $func) {
					$data = $this->$func($data);
				}
			}
		}

		return $data;
	}

	public function first($column, $value, $orderby = 'desc')
	{

		$column = addslashes($column);
		$primary_key = $this->get_primary_key($this->table);

		$query = "select * from $this->table where $column = :value order by $primary_key $orderby";
		$data = $this->query($query, [
			'value' => $value
		]);

		//run functions after select
		if (is_array($data)) {
			if (property_exists($this, 'afterSelect')) {
				foreach ($this->afterSelect as $func) {
					$data = $this->$func($data);
				}
			}
		}

		if (is_array($data)) {
			$data = $data[0];
		}
		return $data;
	}

	public function findAll($orderby = 'desc', $limit = 100, $offset = 0)
	{

		$primary_key = $this->get_primary_key($this->table);

		$query = "select * from $this->table order by $primary_key $orderby limit $limit offset $offset";
		$data = $this->query($query);

		//run functions after select
		if (is_array($data)) {
			if (property_exists($this, 'afterSelect')) {
				foreach ($this->afterSelect as $func) {
					$data = $this->$func($data);
				}
			}
		}

		return $data;
	}

	public function insert($data)
	{
		// Remove unwanted columns
		if (property_exists($this, 'allowedColumns')) {
			foreach ($data as $key => $column) {
				if (!in_array($key, $this->allowedColumns)) {
					unset($data[$key]);
				}
			}
		}

		// Run functions before insert
		if (property_exists($this, 'beforeInsert')) {
			foreach ($this->beforeInsert as $func) {
				$data = $this->$func($data);
			}
		}

		// Filter out empty keys (just in case)
		$data = array_filter($data, function ($key) {
			return $key !== '' && $key !== null;
		}, ARRAY_FILTER_USE_KEY);

		// Escape all column names with backticks
		$keys = array_keys($data);
		$columns = implode(',', array_map(fn($col) => "`$col`", $keys));
		$values  = ':' . implode(',:', $keys);

		$query = "INSERT INTO `$this->table` ($columns) VALUES ($values)";

		return $this->query($query, $data);
	}


	public function update($id, $data)
	{
		// Remove unwanted columns
		if (property_exists($this, 'allowedColumns')) {
			foreach ($data as $key => $column) {
				if (!in_array($key, $this->allowedColumns)) {
					unset($data[$key]);
				}
			}
		}

		// Run any pre-update hooks
		if (property_exists($this, 'beforeUpdate')) {
			foreach ($this->beforeUpdate as $func) {
				$data = $this->$func($data);
			}
		}

		// Filter out empty keys just in case
		$data = array_filter($data, function ($key) {
			return $key !== '' && $key !== null;
		}, ARRAY_FILTER_USE_KEY);

		// Build query safely with backticks for all column names
		$str = "";
		foreach ($data as $key => $value) {
			$str .= "`$key` = :$key, ";
		}
		$str = rtrim($str, ", ");

		$data['id'] = $id;
		$query = "UPDATE `$this->table` SET $str WHERE `id` = :id";

		return $this->query($query, $data);
	}


	public function delete($id)
	{

		$query = "delete from $this->table where id = :id";
		$data['id'] = $id;
		return $this->query($query, $data);
	}
}
