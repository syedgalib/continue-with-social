<?php

namespace ContinueWithSocial\App\DTO;

defined( 'ABSPATH' ) || exit;

use ContinueWithSocial\WpMVC\DTO\DTO;

class AuthenticatedUserDTO extends DTO {
    private string $first_name;
    private ?string $last_name;
    private string $email;
    private ?string $avatar_url;
    private ?string $expires_at;

    /**
     * Get the value of first_name
     *
     * @return string
     */
    public function get_first_name(): string {
        return $this->first_name;
    }
    
    /**
     * Set the value of first_name
     *
     * @param string $first_name
     * @return self
     */
    public function set_first_name( string $first_name ): self {
        $this->first_name = $first_name;
    
        return $this;
    }

    /**
     * Get the value of last_name
     *
     * @return ?string
     */
    public function get_last_name(): ?string {
        return $this->last_name;
    }
    
    /**
     * Set the value of last_name
     *
     * @param ?string $last_name
     * @return self
     */
    public function set_last_name( ?string $last_name ): self {
        $this->last_name = $last_name;
    
        return $this;
    }

    /**
     * Get the value of email
     *
     * @return string
     */
    public function get_email(): string {
        return $this->email;
    }
    
    /**
     * Set the value of email
     *
     * @param string $email
     * @return self
     */
    public function set_email( string $email ): self {
        $this->email = $email;
    
        return $this;
    }

    /**
     * Get the value of avatar_url
     *
     * @return ?string
     */
    public function get_avatar_url(): ?string {
        return $this->avatar_url;
    }
    
    /**
     * Set the value of avatar_url
     *
     * @param ?string $avatar_url
     * @return self
     */
    public function set_avatar_url( ?string $avatar_url ): self {
        $this->avatar_url = $avatar_url;
    
        return $this;
    }

    /**
     * Get the value of expires_at
     *
     * @return ?string
     */
    public function get_expires_at(): ?string {
        return $this->expires_at;
    }
    
    /**
     * Set the value of expires_at
     *
     * @param ?string $expires_at
     * @return self
     */
    public function set_expires_at( ?string $expires_at ): self {
        $this->expires_at = $expires_at;
    
        return $this;
    }
}