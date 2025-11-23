/*
 * SensorManager.java
 * Renombrado desde SensorMannager para mejorar claridad y estilo.
 */
package ejercicio2.classes;

import ejercicio2.enums.Status;
import java.util.ArrayList;
import java.util.List;

/**
 * Gestiona sensores para un cliente (estado privado por conexión).
 */
public class SensorManager {

    private List<Sensor> sensors;

    public SensorManager() {
        this.sensors = new ArrayList<>();
    }

    public boolean addSensor(Sensor sensor) {
        Sensor existSensor = this.findById(sensor.getId());
        if (existSensor != null) {
            return false;
        }
        this.sensors.add(sensor);
        return true;
    }

    public Sensor findById(String id) {
        Sensor sensorFounded = null;
        for (Sensor sensor : this.sensors) {
            if (sensor.getId().equals(id)) {
                sensorFounded = sensor;
                break;
            }
        }
        return sensorFounded;
    }

    public Sensor getCriticStatus() {
        Status max = Status.HIGHER;
        Sensor sensorMax = null;
        for (Sensor sensor : this.sensors) {
            if (sensor.getStatus().equals(max)) {
                sensorMax = sensor;
                break;
            }
        }
        return sensorMax;
    }
}
